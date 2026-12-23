export default function (opts) {
    const defaultSize = (opts && opts.defaultSize) || 32;
    const path = (opts && opts.path) || "svgs/";
    const styleText = `
        :host, :host(.palette0) {color: currentColor;
            --color0: #0af;
            --color1: #965eeb;
            --color2: #ff4053;
            --color3: #04e061;
            --color4: #fff;
            --color5: #f1117e;
            --color6: #005bff;
            --color7: #ed143b;
            --color8: #100943;
            --color9: #ff2b42;
            --color10: #07f;
            --color11: #34004f;
            --color12: #000;
            --color13: #ffe033;
            --color14: #fc0;
            --color15: #fd0;
            --color16: #ff5226;
        }`;
    function isNumber(x) {
        return !Number.isNaN(x) && typeof x === "number";
    }
    function setSize(svg, size) {
        let height;
        let sizeUnit;
        let viewBox;
        let width;
        if (typeof size === "string") {
            sizeUnit = size.match(/[^\d.]*$/)[0];
            size= parseFloat(size);
        } else if (!isNumber(size)) {
            size = defaultSize;
        }
        if (!isNumber(size)) {
            return;
        }
        viewBox = svg.getAttribute("viewBox");
        if (typeof viewBox === "string") {
            viewBox = viewBox.trim().split(/\s+/);
            width = Number(viewBox[2]);
            height = Number(viewBox[3]);
            if (isNumber(width) && isNumber(height)) {
                width = size * width / height;
                height = size;
            } else {
                width = size;
                height = size;
            }
        }
        if (typeof sizeUnit === "string") {
            width += sizeUnit;
            height += sizeUnit;
        }
        svg.setAttribute("width", width);
        svg.setAttribute("height", height);
    }
    customElements.define("ri-icon", class extends HTMLElement {
        constructor() {
            super();
            this.attachShadow({mode: "open"});
        }
        static get observedAttributes() {
            return ["name", "size"];
        }
        connectedCallback() {
            this.render();
        }
        disconnectedCallback() {
            try {
                this.abortSignal.abort();
            } catch (ignore) {}
        }
        render() {
            let name = this.getAttribute("name");
            let size;
            let src = path;
            if (typeof name !== "string") {
                return;
            }
            if (src && !src.endsWith("/")) {
                src = src + "/";
            }
            src = src + name + ".svg";
            try {
                this.abortSignal.abort();
            } catch (ignore) {}
            this.fetchSvg(src).then((svg) => {
                let div = document.createElement("div");
                let style;
                div.innerHTML = svg;
                svg = div.querySelector("svg");
                if (!svg) {
                    return;
                }
                size = this.getAttribute("size");
                if (typeof size === "string") {
                    setSize(svg, size);
                } else {
                    setSize(svg, defaultSize);
                }
                style = document.createElement("style");
                style.textContent = styleText;
                this.shadowRoot.replaceChildren(style, svg);
            });
        }
        attributeChangedCallback(name, oldValue, newValue) {
            let svg = this.shadowRoot.querySelector("svg");
            if (svg) {
                if (name === "size") {
                    setSize(svg, newValue);
                } else {
                    this.render();
                }
            }
        }
        fetchSvg(src) {
            this.abortSignal = (new AbortController()).signal;
            return fetch(src, this.abortSignal).then(function (result) {
                if (result.status === 200) {
                    return result.text();
                }
                return;
            });
        }
    });
};
