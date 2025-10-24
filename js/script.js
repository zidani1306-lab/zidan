// Client-side form validation + small UX
document.addEventListener('DOMContentLoaded', ()=>{
document.getElementById('tahun').textContent = new Date().getFullYear();


const form = document.getElementById('regForm');
form.addEventListener('submit', (e)=>{
// simple HTML5 validity check
if(!form.checkValidity()){
e.preventDefault();
// show minimal per-field help
const firstInvalid = form.querySelector(':invalid');
firstInvalid.focus();
// brief shake animation
firstInvalid.classList.add('invalid-shake');
setTimeout(()=> firstInvalid.classList.remove('invalid-shake'), 600);
}
});
});


// small CSS-insert for 'invalid-shake'
const style = document.createElement('style');
style.textContent = `@keyframes shake{0%{transform:translateX(0)}25%{transform:translateX(-6px)}50%{transform:translateX(6px)}75%{transform:translateX(-4px)}100%{transform:translateX(0)}} .invalid-shake{animation:shake .45s ease}`;
document.head.appendChild(style);