/**
 * 
 * @param {any} el  
 * @returns {boolean}
 */
const isValidElement = (el) => el instanceof HTMLElement; 

/**
 * 
 * @param {HTMLElement} icon 
 * @param {String} from 
 * @param {String} to 
 * @returns 
 */
function swapIcon(icon, from, to) {
    if(!icon || !from | !to) return;
    
    icon.classList.add('opacity-0', 'scale-50');
    setTimeout(() => {
        icon.classList.replace(from, to);
        icon.classList.remove('opacity-0', 'scale-50');
    }, 150);
}

/**
 * 
 * @param {HTMLElement} subMenu 
 * @param {HTMLElement} arrIcon
 * @param {String} curr
 * @param {String} tar
 * @returns
 * @throws {Error}
 */
function open(subMenu, icon = null, curr, tar) {
    if(!subMenu) return;
    if((curr !== null || tar !== null) && icon === null) throw new Error('Filling in any of icon, curr, or tar requires all three to be filled!');

    subMenu.classList.remove("grid-rows-[0fr]", "opacity-0");
    subMenu.classList.add("grid-rows-[1fr]", "opacity-100");
    if(icon) swapIcon(icon, curr, tar);
}

/**
 * 
 * @param {HTMLElement} subMenu 
 * @param {HTMLElement} arrIcon
 * @param {String} curr
 * @param {String} tar
 * @returns
 * @throws {Error}
 */
function close(subMenu, icon = null, curr, tar) {
    if(!subMenu) return;
    if((curr !== null || tar !== null) && icon === null) throw new Error('Filling in any of icon, curr, or tar requires all three to be filled!');

    subMenu.classList.remove("grid-rows-[1fr]", "opacity-100");
    subMenu.classList.add("grid-rows-[0fr]", "opacity-0");
    if(icon) swapIcon(icon, tar, curr);
}

/**
 * 
 * @param {HTMLElement} elements 
 * @returns 
 */
function dropDown(element) {
    if(!isValidElement(element)) return;

    const targetId = element.getAttribute("data-target");
    const subMenu = document.getElementById(targetId);
    const icon = element.querySelector(".arrow")

    if(!targetId || !subMenu || !icon) return;

    const current = icon.getAttribute('current');
    const target = icon.getAttribute('target');

    const isOpen = subMenu.classList.contains("grid-rows-[1fr]") && subMenu.classList.contains("opacity-100");

    try{
        if(isOpen) close(subMenu, icon, current, target);
        else open(subMenu, icon, current, target);
    }catch (err) {
        console.log(err);
    }

    return;
}

/**
 * 
 * @param {HTMLElement} parentElement 
 * @param {String} dataName 
 * @returns 
 */
export function dropdownToggle(parentElement, dataName) {
    if(!isValidElement(parentElement)) return;

    parentElement.addEventListener("click", event => {
        const eTarget = event.target.closest(dataName);
        // console.log(dataName);
        if(eTarget) {
            dropDown(eTarget);
        }
    })

    return;
}