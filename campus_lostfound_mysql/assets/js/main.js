// assets/js/main.js
document.addEventListener('DOMContentLoaded', ()=> {
  const search = document.getElementById('q');
  if(search){
    search.addEventListener('input', (e)=>{
      const q = e.target.value.toLowerCase();
      document.querySelectorAll('.card-item').forEach(card=>{
        const title = card.querySelector('.title').innerText.toLowerCase();
        const loc = card.querySelector('.loc') ? card.querySelector('.loc').innerText.toLowerCase() : '';
        if(title.includes(q) || loc.includes(q)) card.style.display = '';
        else card.style.display = 'none';
      });
    });
  }
});
