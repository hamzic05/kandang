export class EventBus{
    #target;
    #subs = [];

    /**
     * 
     * @param {HTMLElement} page 
     */
    constructor(page) {
        this.#target = new EventTarget();
    }

    /**
     * 
     * @param {string} name 
     * @param {object} details 
     */
    emit = (name, details) => {
       this.#target.dispatchEvent(new CustomEvent(name, {detail: details})) 
    }

    /**
     * 
     * @param {string} name 
     * @param {(callback) => void} handler 
     */
    listen = (name, handler) => {
        this.#target.addEventListener(name, handler)
        this.#subs.push([name, handler]);
        return () => this.off(name, handler);
    }

    /**
     * 
     * @param {string} name 
     * @param {(callback) => void} handler 
     */
    off = (name, handler) => {
        this.#target.removeEventListener(name, handler);
        this.#subs = this.#subs.filter(v => !(v[0] === name && v[1] === handler));
    }
}