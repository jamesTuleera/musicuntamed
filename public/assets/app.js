var MU_NAV=[
  {href:'dashboard.html',label:'Dashboard'},
  {href:'settings.html',label:'Settings/Profile'},
  {href:'epk-builder.html',label:'AI EPK Builder'},
  {href:'public-epk.html',label:'Public EPK Profile'},
  {href:'upload-music.html',label:'Upload Music'},
  {href:'blog-post.html',label:'Blog Post'},
  {href:'lifestyle-post.html',label:'Lifestyle Post'}
];
function muRenderSidebar(active){
  var mount=document.getElementById('mu-sidebar-mount');
  if(!mount)return;
  var navHtml=MU_NAV.map(function(n){
    return '<a href="'+n.href+'" class="'+(n.href===active?'active':'')+'">'+n.label+'</a>';
  }).join('');
  mount.innerHTML=
    '<div class="mu-logo"><span style="font-size:1.3rem">🎧</span> Music Unltamed</div>'+
    '<nav class="mu-nav">'+navHtml+'</nav>'+
    '<a href="login.html" class="mu-logout">Log Out</a>';
}

document.addEventListener('DOMContentLoaded',function(){
  if(typeof MU_ACTIVE!=='undefined'){muRenderSidebar(MU_ACTIVE);}
  var toggle=document.getElementById('mu-menu-toggle');
  var sidebar=document.querySelector('.mu-sidebar');
  if(toggle&&sidebar){toggle.addEventListener('click',function(){sidebar.classList.toggle('open');});}

  document.querySelectorAll('input[type="file"]').forEach(function(input){
    var label=document.querySelector('[data-file-label="'+input.id+'"]');
    if(!label)return;
    var base=label.textContent;
    input.addEventListener('change',function(){
      label.textContent=input.files.length?input.files[0].name:base;
    });
  });

  document.querySelectorAll('form[data-mu-form]').forEach(function(form){
    form.addEventListener('submit',function(e){
      e.preventDefault();
      var btn=form.querySelector('[type="submit"]');
      var original=btn.textContent;
      btn.textContent='Saved ✓';
      setTimeout(function(){btn.textContent=original;},1800);
    });
  });
});
