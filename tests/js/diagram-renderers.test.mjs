import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { test } from 'node:test';

const view = readFileSync(new URL('../../resources/views/demo/partials/diagram-renderers.blade.php', import.meta.url), 'utf8');
const script = view.match(/<script type="module">([\s\S]*)<\/script>/)[1]
    .replace('@json($scope)', '".diagram-draw"')
    .replace(/await import\([^)]*\)/, 'await Promise.reject(new Error("offline"))');
const hydrate = new (async () => {}).constructor('window', 'document', script);

class Element {
    children = [];
    parent = null;
    style = {};
    constructor(name, textContent = '') { Object.assign(this, { name, textContent }); }
    appendChild(child) { child.parent = this; this.children.push(child); }
    after(node) { node.parent = this.parent; this.parent.children.splice(this.parent.children.indexOf(this) + 1, 0, node); }
    remove() { this.parent.children.splice(this.parent.children.indexOf(this), 1); }
    replaceWith(node) { this.after(node); this.remove(); }
    querySelector() { return this; }
    querySelectorAll(selector) { return this.children.filter((child) => child.name === selector); }
}

const sources = { 'div.vega-lite': '{"mark": "bar"}', 'div.chart': '{"type": "bar"}', 'pre.wavedrom': '{"signal": []}', 'pre.abc': 'X:1' };

async function run(selector, draw) {
    const root = new Element('root');
    root.appendChild(new Element(selector, sources[selector]));
    const document = { querySelectorAll: () => [root], createElement: (name) => new Element(name) };
    const attempt = (target) => { assert.equal(target.parent, root); return draw(target, root); };
    const window = {
        vegaEmbed: async (target) => attempt(target),
        Chart: function (canvas) { attempt(canvas.parent); },
        WaveDrom: { renderWaveForm: (i, source, prefix) => attempt(root.children.find((el) => el.id === prefix + i)) },
        ABCJS: { renderAbc: attempt },
    };
    await hydrate(window, document);
    await new Promise((resolve) => setImmediate(resolve));
    return root.children.map((child) => child.name);
}

for (const selector of Object.keys(sources)) {
    test(`${selector} keeps its source when drawing fails`, async () => {
        assert.deepEqual(await run(selector, () => { throw new Error('bad diagram'); }), [selector]);
    });

    test(`${selector} shows its source until the drawing replaces it`, async () => {
        let during;
        const names = await run(selector, (target, root) => { during = root.children[0].name; });
        assert.equal(during, selector);
        assert.deepEqual(names, ['div']);
    });
}
