document.addEventListener('DOMContentLoaded', function () {
    const swtch = document.querySelectorAll('[role="switch"]');
    if(!swtch) return;

    // console.log('switch');

    swtch.forEach(e => {
        e.addEventListener('click', () => {
            if(e.getAttribute('aria-disabled') === 'true') return;
            let isOn = e.getAttribute('aria-checked') === 'true';
            e.setAttribute('aria-checked', String(!isOn));
        })
    })
})