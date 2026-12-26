document.addEventListener('DOMContentLoaded', function () {
    const triSwtch = document.querySelectorAll('[role="tri-switch"]');
    if(!triSwtch) return;

    triSwtch.forEach(el => {
        const container = el.querySelector('[data-container]');
        const childs = [...container.children];
        if(!container || !childs) return;
        
        childs.forEach(child => {
            if(child.dataset.ts === 'neutral'){
                child.addEventListener('click', () => {
                    if(el.getAttribute('aria-disabled') === 'true') return;
                    console.log('nnextfil');
                    next(el, childs)
                });
                return;
            };
            
            child.addEventListener('click', () => {
                if(el.getAttribute('aria-disabled') === 'true') return;
                console.log('choosefil');
                setActive(el, child.dataset.ts)
            })
        });
    });
});

/**
 * 
 * @param {HTMLElement} parent 
 * @param {string} value 
 * @returns 
 */
function setActive(parent, value) {
    if(!parent || value.trim() === '') return;
    parent.dataset.active = value;
}

/**
 * @param {HTMLElement} parent
 * @param {Array} childs
 * @param {String} tsVActive 
 * @returns 
 */
function next(parent, childs) {
    if(!parent || !childs) return;
    let tsVActive = parent.dataset.active;
    const tsVList = childs.map(c => c.dataset.ts);
    const nxtI = (tsVList.indexOf(tsVActive) + 1) % tsVList.length;
    parent.dataset.active = tsVList[nxtI];
}