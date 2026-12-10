document.addEventListener('DOMContentLoaded',()=>{
 document.querySelectorAll('[data-big]').forEach(b=>b.onclick=()=>{document.getElementById('big').src=b.dataset.big});
 document.querySelectorAll('form[data-confirm]').forEach(f=>f.onsubmit=e=>{if(!confirm(f.dataset.confirm))e.preventDefault()});
 document.querySelectorAll('input[type=file][data-preview]').forEach(i=>i.onchange=()=>{const t=document.getElementById(i.dataset.preview),f=i.files[0];if(f){t.src=URL.createObjectURL(f);t.hidden=false}});
 const r=document.getElementById('rent');
 if(r){const s=r.start,e=r.end,c=document.getElementById('calc'),p=+r.dataset.price,dep=+r.dataset.deposit,n=x=>x.toLocaleString();
  s.min=e.min=new Date().toISOString().slice(0,10);
  const up=()=>{if(s.value&&e.value&&e.value>=s.value){const d=(new Date(e.value)-new Date(s.value))/864e5+1;
   c.textContent=d>7?'Maximum rental is 7 days.':d+' day(s) × ₱'+n(p)+' = ₱'+n(d*p)+' + refundable deposit ₱'+n(dep)}else c.textContent='Pick your dates to see the total.'};
  s.onchange=()=>{e.min=s.value;up()};e.onchange=up}
 const pw=document.getElementById('pw2');
 if(pw)pw.form.onsubmit=ev=>{if(pw.value!==pw.form.password.value){ev.preventDefault();alert('Passwords do not match.')}};
});
