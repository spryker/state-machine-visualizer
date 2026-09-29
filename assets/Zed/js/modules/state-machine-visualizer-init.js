/**
 * Copyright (c) 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

import mermaid from 'mermaid';
import elkLayouts from '@mermaid-js/layout-elk';

class StateMachineVisualizer {
    /**
     * @typedef {Object} configuration
     * @param {number} zoomStep - Amount to increment/decrement per zoom action
     * @param {number} searchHighlightTimeout - Duration in ms before search highlight fades
     * @param {string} highlightColorInitial - CSS color for the initially highlighted state
     * @param {string} highlightColorSearch - CSS color for the search highlight
     * @param {string} cssClassHighlightGlow - CSS class for the highlight glow effect
     * @param {string} selectorMermaid - CSS selector for the Mermaid element
     * @param {string} selectorStateNodeLabel - CSS selector for the state node label
     * @param {string} selectorStateNode - CSS selector for the state node
     * @param {string} containerSelector - CSS selector for the container element
     * @param {string} zoomDisplaySelector - CSS selector for the zoom level display element
     * @param {string} zoomInBtnSelector - CSS selector for the zoom in button
     * @param {string} zoomOutBtnSelector - CSS selector for the zoom out button
     * @param {string} zoomResetBtnSelector - CSS selector for the zoom reset button
     * @param {string} searchFieldSelector - CSS selector for the search input field
     * @param {string} cursorGrab - CSS cursor value for grab state
     * @param {string} cursorGrabbing - CSS cursor value for grabbing state
     */
    static #defaultOptions = {
        zoomStep: 0.1,
        searchHighlightTimeout: 10000,
        highlightColorInitial: 'green',
        highlightColorSearch: 'red',
        cssClassHighlightGlow: 'highlight-glow',
        selectorMermaid: '.mermaid',
        selectorStateNodeLabel: 'p span',
        selectorStateNode: '.node',
        containerSelector: '.state-machine-visualizer-container',
        zoomDisplaySelector: '.js-zoom-level',
        zoomInBtnSelector: '.js-zoom-in-btn',
        zoomOutBtnSelector: '.js-zoom-out-btn',
        zoomResetBtnSelector: '.js-zoom-reset-btn',
        searchFieldSelector: '.js-search',
        cursorGrab: 'grab',
        cursorGrabbing: 'grabbing',
    };

    #currentZoom = 1;
    #offsetX = 0;
    #offsetY = 0;
    #isDragging = false;
    #dragStartX = 0;
    #dragStartY = 0;
    #container = null;
    #mermaidElement = null;
    #zoomDisplay = null;
    #stateMachineConfig = {};
    #initialHighlightState = '';

    constructor(options = {}) {
        this.options = { ...StateMachineVisualizer.#defaultOptions, ...options };
        this.zoomStep = this.options.zoomStep;
        this.searchHighlightTimeout = this.options.searchHighlightTimeout;
        this.highlightColorInitial = this.options.highlightColorInitial;
        this.highlightColorSearch = this.options.highlightColorSearch;
        this.cssClassHighlightGlow = this.options.cssClassHighlightGlow;
        this.selectorMermaid = this.options.selectorMermaid;
        this.selectorStateNodeLabel = this.options.selectorStateNodeLabel;
        this.selectorStateNode = this.options.selectorStateNode;
        this.containerSelector = this.options.containerSelector;
        this.zoomDisplaySelector = this.options.zoomDisplaySelector;
        this.zoomInBtnSelector = this.options.zoomInBtnSelector;
        this.zoomOutBtnSelector = this.options.zoomOutBtnSelector;
        this.zoomResetBtnSelector = this.options.zoomResetBtnSelector;
        this.searchFieldSelector = this.options.searchFieldSelector;
        this.cursorGrab = this.options.cursorGrab;
        this.cursorGrabbing = this.options.cursorGrabbing;

        this.#init();
    }

    #init() {
        mermaid.registerLayoutLoaders(elkLayouts);
        this.#container = document.querySelector(this.containerSelector);
        this.#mermaidElement = this.#container.querySelector(this.selectorMermaid);
        this.#zoomDisplay = document.querySelector(this.zoomDisplaySelector);

        if (this.#container) {
            this.#stateMachineConfig = JSON.parse(this.#container.dataset.stateMachineConfig || '{}');
            this.#initialHighlightState = this.#container.dataset.stateMachineHighlightState || '';
        }

        this.#container.style.cursor = this.cursorGrab;
        this.#bindEvents();
        this.#initializeMermaid();
    }

    async #initializeMermaid() {
        mermaid.initialize(this.#stateMachineConfig);

        await mermaid.run();

        requestAnimationFrame(() => {
            this.#highlightStateNode(this.#initialHighlightState, this.highlightColorInitial);
        });

        const labels = Array.from(document.querySelectorAll('.labelBkg'));
        labels.forEach((label) => {
            if (!label.innerText) {
                return;
            }
            label.style.setProperty('background-color', this.#backgroundUnderElement(label), 'important');
        });
    }

    #backgroundUnderElement(el) {
        // elementsFromPoint only works for coordinates inside the viewport — scroll the element
        // into view first, then restore the scroll position after sampling
        const savedScrollX = window.scrollX;
        const savedScrollY = window.scrollY;
        el.scrollIntoView({ block: 'nearest', inline: 'nearest' });

        const r = el.getBoundingClientRect();
        const x = r.left + r.width / 2;
        const y = r.top + r.height / 2;

        const prev = el.style.pointerEvents;
        el.style.pointerEvents = 'none';

        try {
            const stack = document.elementsFromPoint(x, y);

            for (const candidate of stack) {
                if (candidate.tagName === 'svg') {
                    continue;
                }

                if (candidate === el) continue;

                const cs = getComputedStyle(candidate);
                const bg = cs.backgroundColor;
                if (bg && bg !== 'transparent' && bg !== 'rgba(0, 0, 0, 0)') return bg;

                const fill = cs.fill;
                if (
                    fill &&
                    fill !== 'none' &&
                    fill !== 'transparent' &&
                    fill !== 'rgba(0, 0, 0, 0)' &&
                    this.#hasOwnCSSProperty(candidate, 'fill')
                ) {
                    return fill;
                }
            }

            return null;
        } finally {
            el.style.pointerEvents = prev;
            window.scrollTo(savedScrollX, savedScrollY);
        }
    }

    #hasOwnCSSProperty(element, property) {
        if (element.style[property]) return true;

        for (const sheet of document.styleSheets) {
            try {
                for (const rule of sheet.cssRules) {
                    if (rule instanceof CSSStyleRule && rule.style[property] && element.matches(rule.selectorText)) {
                        return true;
                    }
                }
            } catch {
                // Cross-origin stylesheets are inaccessible — skip silently
            }
        }

        return false;
    }

    #highlightStateNode(stateName, color, timeout) {
        if (!stateName) {
            return;
        }

        const paragraphs = this.#container.querySelectorAll(this.selectorStateNodeLabel);
        let hasScrolled = false;

        for (const paragraph of paragraphs) {
            if (paragraph.textContent.trim() !== stateName) {
                continue;
            }

            const wrapper = paragraph.closest(this.selectorStateNode);

            if (!wrapper) {
                continue;
            }

            wrapper.classList.add(this.cssClassHighlightGlow);

            if (color) {
                wrapper.classList.add(`${this.cssClassHighlightGlow}--${color}`);
            }

            if (timeout) {
                this.#scheduleHighlightRemoval(wrapper, color, timeout);
            }

            if (!hasScrolled) {
                this.#scrollToState(wrapper);
                hasScrolled = true;
            }
        }
    }

    #scrollToState(wrapper) {
        const wrapperRect = wrapper.getBoundingClientRect();
        const containerRect = this.#container.getBoundingClientRect();

        const wrapperCenterX = wrapperRect.left + wrapperRect.width / 2;
        const wrapperCenterY = wrapperRect.top + wrapperRect.height / 2;

        const containerCenterX = containerRect.left + containerRect.width / 2;
        const containerCenterY = containerRect.top + containerRect.height / 2;

        this.#offsetX += containerCenterX - wrapperCenterX;
        this.#offsetY += containerCenterY - wrapperCenterY;

        this.#applyTransform();
    }

    #scheduleHighlightRemoval(wrapper, color, timeout) {
        setTimeout(() => {
            wrapper.classList.remove(this.cssClassHighlightGlow);

            if (color) {
                wrapper.classList.remove(`${this.cssClassHighlightGlow}--${color}`);
            }
        }, timeout);
    }

    #applyTransform() {
        this.#mermaidElement.style.transform = `translate(${this.#offsetX}px, ${this.#offsetY}px) scale(${this.#currentZoom})`;
        this.#mermaidElement.style.transformOrigin = 'top left';
        this.#zoomDisplay.textContent = `${Math.round(this.#currentZoom * 100)}%`;
    }

    #zoomIn() {
        this.#currentZoom += this.zoomStep;
        this.#applyTransform();
    }

    #zoomOut() {
        this.#currentZoom = Math.max(this.zoomStep, this.#currentZoom - this.zoomStep);
        this.#applyTransform();
    }

    #resetZoom() {
        this.#currentZoom = 1;
        this.#offsetX = 0;
        this.#offsetY = 0;
        this.#applyTransform();
    }

    #onDragStart(event) {
        if (event.ctrlKey) {
            return;
        }

        this.#isDragging = true;
        this.#dragStartX = (event.touches ? event.touches[0].clientX : event.clientX) - this.#offsetX;
        this.#dragStartY = (event.touches ? event.touches[0].clientY : event.clientY) - this.#offsetY;
        this.#container.style.cursor = this.cursorGrabbing;
    }

    #onDragMove(event) {
        if (!this.#isDragging || event.ctrlKey) {
            return;
        }

        event.preventDefault();
        this.#offsetX = (event.touches ? event.touches[0].clientX : event.clientX) - this.#dragStartX;
        this.#offsetY = (event.touches ? event.touches[0].clientY : event.clientY) - this.#dragStartY;
        this.#applyTransform();
    }

    #onDragEnd() {
        if (!this.#isDragging) {
            return;
        }

        this.#isDragging = false;
        this.#container.style.cursor = this.cursorGrab;
    }

    #onSearchKeyup(event) {
        if (event.key !== 'Enter') {
            return;
        }

        this.#highlightStateNode(event.target.value, this.highlightColorSearch, this.searchHighlightTimeout);
    }

    #onWheelZoom(event) {
        if (!event.ctrlKey) {
            return;
        }

        event.preventDefault();

        if (event.deltaY < 0) {
            this.#zoomIn();

            return;
        }

        this.#zoomOut();
    }

    #bindEvents() {
        const zoomInBtn = document.querySelector(this.zoomInBtnSelector);
        const zoomOutBtn = document.querySelector(this.zoomOutBtnSelector);
        const zoomResetBtn = document.querySelector(this.zoomResetBtnSelector);
        const searchInput = document.querySelector(this.searchFieldSelector);

        if (zoomInBtn) {
            zoomInBtn.addEventListener('click', () => this.#zoomIn());
        }

        if (zoomOutBtn) {
            zoomOutBtn.addEventListener('click', () => this.#zoomOut());
        }

        if (zoomResetBtn) {
            zoomResetBtn.addEventListener('click', () => this.#resetZoom());
        }

        if (searchInput) {
            searchInput.addEventListener('keyup', (event) => this.#onSearchKeyup(event));
        }

        const alternativeUrlSelect = document.querySelector('.js-alternative-url-select');

        if (alternativeUrlSelect) {
            alternativeUrlSelect.addEventListener('change', (event) => {
                const alternativeUrl = new URL(event.target.value, window.location.origin);

                if (alternativeUrl.origin === window.location.origin) {
                    window.open(alternativeUrl.href, '_blank', 'noopener');
                }

                event.target.selectedIndex = 0;
            });
        }

        this.#container.addEventListener('wheel', (event) => this.#onWheelZoom(event), { passive: false });

        this.#container.addEventListener('mousedown', (event) => this.#onDragStart(event));
        this.#container.addEventListener('mousemove', (event) => this.#onDragMove(event));
        this.#container.addEventListener('mouseup', () => this.#onDragEnd());
        this.#container.addEventListener('mouseleave', () => this.#onDragEnd());

        this.#container.addEventListener('touchstart', (event) => this.#onDragStart(event), { passive: true });
        this.#container.addEventListener('touchmove', (event) => this.#onDragMove(event), { passive: false });
        this.#container.addEventListener('touchend', () => this.#onDragEnd());
    }
}

document.addEventListener('DOMContentLoaded', () => new StateMachineVisualizer());
