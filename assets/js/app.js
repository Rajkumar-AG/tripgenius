/* =========================================================
   TRIPGENIUS GLOBAL JS SYSTEM
   ========================================================= */

window.TG = {

  /*
  |--------------------------------------------------------------------------
  | POST REQUEST
  |--------------------------------------------------------------------------
  */

  async post(url, data){

    const response = await fetch(url, {

      method:'POST',

      headers:{
        'Content-Type':'application/json'
      },

      body:JSON.stringify(data)

    });

    if(!response.ok){

      throw new Error(
        'Request failed: ' + response.status
      );

    }

    return response.json();

  },

  /*
  |--------------------------------------------------------------------------
  | FORMAT INR
  |--------------------------------------------------------------------------
  */

  rupee(amount){

    return '₹' +
      Number(amount || 0)
      .toLocaleString('en-IN');

  },

  /*
  |--------------------------------------------------------------------------
  | TOAST MESSAGE
  |--------------------------------------------------------------------------
  */

  toast(message, type='success'){

    const toast = document.createElement('div');

    toast.className = `
      tg-toast
      tg-toast-${type}
    `;

    toast.innerHTML = `
      <div class="tg-toast-content">
        ${message}
      </div>
    `;

    document.body.appendChild(toast);

    setTimeout(()=>{
      toast.classList.add('show');
    },100);

    setTimeout(()=>{

      toast.classList.remove('show');

      setTimeout(()=>{
        toast.remove();
      },300);

    },3000);

  }

};

/* =========================================================
   CHIP SYSTEM
   ========================================================= */

document.addEventListener('click',(e)=>{

  const chip = e.target.closest('.tg-chip');

  if(!chip) return;

  const input = chip.querySelector('input');

  if(!input) return;

  /*
  |--------------------------------------------------------------------------
  | CHECKBOX
  |--------------------------------------------------------------------------
  */

  if(input.type === 'checkbox'){

    input.checked = !input.checked;

    chip.classList.toggle(
      'active',
      input.checked
    );

  }

  /*
  |--------------------------------------------------------------------------
  | RADIO
  |--------------------------------------------------------------------------
  */

  else if(input.type === 'radio'){

    document
      .querySelectorAll(
        `.tg-chip input[name="${input.name}"]`
      )
      .forEach(i=>{

        i.checked = false;

        i.closest('.tg-chip')
          .classList.remove('active');

      });

    input.checked = true;

    chip.classList.add('active');

  }

});

/* =========================================================
   SCROLL ANIMATION
   ========================================================= */

const tgObserver = new IntersectionObserver(

  entries=>{

    entries.forEach(entry=>{

      if(entry.isIntersecting){

        entry.target.classList.add('tg-visible');

      }

    });

  },

  {
    threshold:.12
  }

);

document
  .querySelectorAll(
    '.tg-feature, .tg-day-card, .tg-trip-card'
  )
  .forEach(el=>{

    el.classList.add('tg-hidden');

    tgObserver.observe(el);

  });

/* =========================================================
   NAVBAR SHADOW ON SCROLL
   ========================================================= */

window.addEventListener('scroll',()=>{

  const nav = document.querySelector('.tg-navbar');

  if(!nav) return;

  if(window.scrollY > 20){

    nav.style.boxShadow =
      '0 10px 35px rgba(15,23,42,.16)';

  }else{

    nav.style.boxShadow =
      '0 8px 30px rgba(91,33,182,.12)';

  }

});

/* =========================================================
   HIDDEN ANIMATION
   ========================================================= */

const style = document.createElement('style');

style.innerHTML = `

.tg-hidden{
  opacity:0;
  transform:translateY(30px);
  transition:.5s ease;
}

.tg-visible{
  opacity:1;
  transform:none;
}

.tg-toast{

  position:fixed;

  right:24px;
  top:24px;

  background:#fff;

  border-radius:16px;

  padding:16px 22px;

  box-shadow:
    0 20px 50px rgba(15,23,42,.15);

  z-index:9999;

  opacity:0;

  transform:
    translateY(-10px);

  transition:.3s ease;

}

.tg-toast.show{

  opacity:1;

  transform:none;

}

.tg-toast-success{
  border-left:5px solid #10b981;
}

.tg-toast-error{
  border-left:5px solid #ef4444;
}

`;

document.head.appendChild(style);