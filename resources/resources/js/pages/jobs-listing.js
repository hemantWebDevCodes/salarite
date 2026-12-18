import $ from 'jquery';
import SalariteUI from '../shared/ui';
$(function () {
 const $page=$('#jobsPage'); if(!$page.length)return;
 // candidate sidebar is back on this page: same mobile drawer as the profile page
 SalariteUI.bindSidebar({toggle:'#sidebarToggle',sidebar:'#appSidebar',backdrop:'#sidebarBackdrop'});
 const $cards=$('.job-card'),$grid=$('#jobsGrid'),$panel=$('#filterPanel'),$backdrop=$('#jfBackdrop');
 const chips=g=>$(`.jf-chips[data-group="${g}"] .jf-chip`),on=g=>chips(g).filter('.is-on'),num=(el,k)=>Number(el.getAttribute('data-'+k))||0;
 const sorters={recent:(a,b)=>num(a,'days')-num(b,'days'),salary_desc:(a,b)=>num(b,'sal-max')-num(a,'sal-max'),salary_asc:(a,b)=>num(a,'sal-min')-num(b,'sal-min'),vacancies:(a,b)=>num(b,'vac')-num(a,'vac')};

 // skills: koi suggestion nahi. Type karte hi filter hota hai, Enter / comma se tag ban jata hai
 const MAX_SKILLS=10,$skillTags=$('.jf-chips[data-group="skills"]');
 function addSkill(raw){
  const name=String(raw||'').replace(/,/g,' ').trim().replace(/\s+/g,' ');
  if(!name)return false;
  const dup=chips('skills').filter((_,e)=>String($(e).data('value')).toLowerCase()===name.toLowerCase()).length;
  if(!dup&&chips('skills').length<MAX_SKILLS)$('<button type="button" class="jf-chip is-on" aria-pressed="true"></button>').attr({'data-value':name,'aria-label':'Remove skill '+name}).text(name).appendTo($skillTags);
  return true;
 }
 const skillTerms=()=>chips('skills').map((_,e)=>String($(e).data('value')).toLowerCase()).get().concat(($('#skillSearch').val()||'').toLowerCase().trim()||[]);

 function activeCount(){
  return ($('#jobSearch').val().trim()?1:0)+($('#locationFilter').val()?1:0)+on('exp').length+(($('#salaryMin').val()||$('#salaryMax').val())?1:0)+skillTerms().length+on('type').length;
 }

 function filterJobs(){
  syncDd();
  const q=($('#jobSearch').val()||'').toLowerCase().trim(),words=q.split(/\s+/).filter(Boolean),loc=($('#locationFilter').val()||'').toLowerCase().trim(),
   types=on('type').map((_,e)=>$(e).data('value')).get(),
   skills=skillTerms(),
   exps=on('exp').get().map(e=>[Number(e.dataset.min),Number(e.dataset.max)]), // plain map: jQuery .map would flatten the pairs
   min=Number($('#salaryMin').val())||0,max=Number($('#salaryMax').val())||Infinity,
   sort=on('sort').first().data('value')||'recent';let visible=0;
  $cards.each(function(){
   const $c=$(this),jobSkills=String($c.attr('data-skills')).split('|'),eMin=num(this,'exp-min'),eMax=num(this,'exp-max');
   const hay=String($c.attr('data-search')),ok=(!words.length||words.every(w=>hay.includes(w)))
    &&(!loc||String($c.attr('data-location')).toLowerCase().includes(loc))
    &&(!types.length||types.includes($c.data('type')))
    &&(!skills.length||skills.some(t=>jobSkills.some(js=>js.includes(t))))
    &&(!exps.length||exps.some(([a,b])=>eMin<=b&&eMax>=a))
    &&(num(this,'sal-max')>=min&&num(this,'sal-min')<=max);
   $c.toggle(ok);if(ok)visible++;
  });
  $cards.get().sort(sorters[sort]||sorters.recent).forEach(c=>$grid.append(c));
  const n=activeCount();
  $('#resultCount,#showingCount').text(visible);
  $('#jobsEmpty').prop('hidden',visible!==0);$grid.toggle(visible>0);
  $('#activeCount').text(n);$('#clearAll').prop('hidden',n===0);
  $('#toolbarCount').text(n).prop('hidden',n===0);
  syncPops();
 }

 // ---- desktop filter row: each group is a pill that opens a small popover (drawer mode shows them inline) ----
 function popCount(key){
  if(key==='exp'||key==='type'||key==='skills')return chips(key).filter(key==='skills'?'*':'.is-on').length+(key==='skills'&&($('#skillSearch').val()||'').trim()?1:0);
  if(key==='salary')return ($('#salaryMin').val()||$('#salaryMax').val())?1:0;
  return 0;
 }
 function syncPops(){
  $('.jf-pop').each(function(){
   const $p=$(this),key=$p.data('pop');
   if(key==='sort'){$('#sortLabel').text(on('sort').first().text()||'Newest first');return;}
   const n=popCount(key);
   $p.find('.jf-pop-count').text(n).prop('hidden',n===0);
   $p.toggleClass('has-value',n>0);
  });
 }
 function closePops(except){
  $('.jf-pop.is-open').not(except||[]).removeClass('is-open').find('.jf-pop-btn').attr('aria-expanded','false');
 }
 $(document).on('click','.jf-pop-btn',function(e){
  e.stopPropagation();
  const $p=$(this).closest('.jf-pop'),open=!$p.hasClass('is-open');
  closePops();closeDd();
  $p.toggleClass('is-open',open);$(this).attr('aria-expanded',String(open));
 });
 $(document).on('click',e=>{if(!document.contains(e.target))return;if(!$(e.target).closest('.jf-pop').length)closePops();}); // removed skill chip is no longer in the DOM: ignore
 $(document).on('keydown',e=>{if(e.key==='Escape')closePops();});
 // choosing a sort option closes its popover (single choice)
 $panel.on('click','.jf-pop--sort .jf-chip',()=>closePops());

 // chips: sort is single choice, experience / job type allow several, skill tag click = remove
 $panel.on('click','.jf-chip',function(){
  const $c=$(this),g=$c.closest('.jf-chips').data('group');
  if(g==='skills'){$c.remove();filterJobs();return;}
  if(g==='sort'){chips('sort').removeClass('is-on').attr('aria-pressed','false');$c.addClass('is-on').attr('aria-pressed','true');filterJobs();return;}
  const s=!$c.hasClass('is-on');
  if(g==='exp')chips('exp').removeClass('is-on').attr('aria-pressed','false'); // experience: sirf ek select (dobara click = hata do)
  $c.toggleClass('is-on',s).attr('aria-pressed',String(s));
  filterJobs();
 });
 $('#jobSearch,#locationFilter').on('input change',filterJobs);
 $('#salaryMin,#salaryMax').on('change',function(){ // keep min <= max
  const a=Number($('#salaryMin').val())||0,b=Number($('#salaryMax').val())||0;
  if(a&&b&&a>b)$(this).is('#salaryMin')?$('#salaryMax').val(''):$('#salaryMin').val('');
  filterJobs();
 });
 // header search box <-> keyword box: dono sync, type karte hi list filter hoti hai (page reload nahi)
 const $hdSearch=$('.hd-search input');
 { const q=new URLSearchParams(window.location.search).get('q'); if(q){ $('#jobSearch').val(q); $hdSearch.val(q); } }
 $hdSearch.on('input',function(){ $('#jobSearch').val(this.value); filterJobs(); });
 $('#jobSearch').on('input',function(){ $hdSearch.val(this.value); });
 $('.hd-search').on('submit',function(e){ e.preventDefault(); filterJobs(); $grid[0].scrollIntoView({behavior:'smooth',block:'start'}); });
 $('#jobSearch').on('keydown',function(e){ if(e.key==='Enter'){ e.preventDefault(); filterJobs(); } });
 // skills: "react, php" type ya paste karo -> har comma par tag; Enter / focus-out par bacha hua text bhi tag
 function commitSkills($in,flush){
  const parts=String($in.val()).split(/[,;\n]/),rest=flush?'':parts.pop();
  let added=false;parts.forEach(p=>{if(addSkill(p))added=true;});
  if(flush||parts.length)$in.val(rest);
  return added;
 }
 $('#skillBox').on('click',function(e){if(!$(e.target).closest('.jf-chip').length)$('#skillSearch').trigger('focus');});
 $('#skillSearch').on('input',function(){commitSkills($(this),false);filterJobs();})
  .on('keydown',function(e){
   if(e.key==='Enter'){e.preventDefault();commitSkills($(this),true);filterJobs();}
   else if(e.key==='Backspace'&&!this.value){chips('skills').last().remove();filterJobs();}
  })
  .on('blur',function(){if(this.value.trim()){commitSkills($(this),true);filterJobs();}});

 function clearFilters(){
  $('#jobSearch,#skillSearch,.hd-search input').val('');$('#locationFilter').val('');$('#salaryMin,#salaryMax').val('');
  chips('skills').remove();
  ['exp','type'].forEach(g=>chips(g).removeClass('is-on').attr('aria-pressed','false'));
  filterJobs();
 }
 function resetAll(){
  clearFilters();
  chips('sort').removeClass('is-on').attr('aria-pressed','false').first().addClass('is-on').attr('aria-pressed','true');
  filterJobs();
 }
 $('#clearAll').on('click',clearFilters);
 $('#resetFilters,#emptyReset').on('click',resetAll);

 // drawer on tablet / mobile (the panel is a normal sticky sidebar on desktop)
 const drawer=window.matchMedia('(max-width: 1199.98px)');
 function setDrawer(open){
  $panel.toggleClass('is-open',open);$backdrop.toggleClass('is-open',open);
  $('#openFilters').attr('aria-expanded',String(open));$('body').toggleClass('jf-lock',open);
  if(open)$('#closeFilters').trigger('focus');else if(drawer.matches)$('#openFilters').trigger('focus');
 }
 $('#openFilters').on('click',()=>setDrawer(true));
 $('#closeFilters').add($backdrop).on('click',()=>setDrawer(false));
 $('#applyFilters').on('click',function(){
  filterJobs();
  if($panel.hasClass('is-open')){setDrawer(false);$grid[0].scrollIntoView({behavior:'smooth',block:'start'});}
 });
 $(document).on('keydown',e=>{if(e.key==='Escape'&&$panel.hasClass('is-open'))setDrawer(false);});
 drawer.addEventListener('change',e=>{if(!e.matches)setDrawer(false);});

 // ---- styled dropdowns: native <select> hidden but always kept in sync (so all filters keep working) ----
 function syncDd(){
  $('.jf-dd').each(function(){
   const $dd=$(this),$s=$dd.prevAll('select').first(),v=String($s.val()??'');
   $dd.find('.jf-dd-btn span').text($s.find('option:selected').text());
   $dd.find('.jf-dd-item').each(function(){const on=$(this).attr('data-v')===v;$(this).toggleClass('is-on',on).attr('aria-selected',String(on));});
   $dd.toggleClass('has-value',v!==''&&v!=='all'&&v!=='recent');
  });
 }
 function closeDd(){
  $('.jf-dd.is-open').removeClass('is-open up').find('.jf-dd-btn').attr('aria-expanded','false');
  $('.jf-dd-menu').prop('hidden',true);
 }
 $('select.jf-select').each(function(){
  const $s=$(this).addClass('jf-native').attr({tabindex:'-1','aria-hidden':'true'});
  const $dd=$('<div class="jf-dd"><button type="button" class="jf-dd-btn jf-input" aria-haspopup="listbox" aria-expanded="false"><span></span><i class="bi bi-chevron-down" aria-hidden="true"></i></button><ul class="jf-dd-menu" role="listbox" hidden></ul></div>');
  const $ul=$dd.find('ul');
  $s.find('option').each(function(){$ul.append($('<li class="jf-dd-item" role="option" tabindex="-1"></li>').attr('data-v',this.value).text($(this).text()));});
  $dd.on('keydown',function(e){
   const $items=$dd.find('.jf-dd-item'),$btn=$dd.find('.jf-dd-btn'),open=$dd.hasClass('is-open'),i=$items.index(document.activeElement);
   if(e.key==='Escape'&&open){e.stopPropagation();closeDd();$btn.trigger('focus');}
   else if(e.key==='ArrowDown'||e.key==='ArrowUp'){
    e.preventDefault();
    if(!open){$btn.trigger('click');return;}
    const n=e.key==='ArrowDown'?Math.min(i+1,$items.length-1):Math.max(i<0?0:i-1,0);
    $items.eq(n).trigger('focus');
   }
   else if((e.key==='Enter'||e.key===' ')&&i>-1){e.preventDefault();$items.eq(i).trigger('click');}
  });
  $s.after($dd);
 });
 $(document).on('click','.jf-dd-btn',function(e){
  e.stopPropagation();
  const $dd=$(this).closest('.jf-dd'),was=$dd.hasClass('is-open');
  closeDd();closePops($dd.closest('.jf-pop'));if(was)return;
  const $m=$dd.find('.jf-dd-menu').prop('hidden',false);
  $dd.addClass('is-open');$(this).attr('aria-expanded','true');
  if(drawer.matches){ // drawer: body scrolls, so flip / scroll to keep the menu visible
   const bodyR=$('.jf-body')[0].getBoundingClientRect(),btnR=this.getBoundingClientRect(),h=$m.outerHeight()+12,room=bodyR.bottom-btnR.bottom;
   $dd.toggleClass('up',room<h&&(btnR.top-bodyR.top)>room);
   if(room<h&&!$dd.hasClass('up'))$('.jf-body')[0].scrollBy({top:h-room+8,behavior:'smooth'});
  }
  const on=$m.find('.is-on')[0];if(on)$m.scrollTop(on.offsetTop-$m.height()/2+on.offsetHeight/2);
 });
 $(document).on('click','.jf-dd .jf-dd-item',function(){
  const $dd=$(this).closest('.jf-dd');
  $dd.prevAll('select').first().val($(this).attr('data-v')).trigger('change');
  closeDd();syncDd();$dd.find('.jf-dd-btn').trigger('focus');
 });
 $(document).on('click',e=>{if(!$(e.target).closest('.jf-dd').length)closeDd();});

 filterJobs();
 $('[data-view]').on('click',function(){$('[data-view]').removeClass('is-active').attr('aria-pressed','false');$(this).addClass('is-active').attr('aria-pressed','true');$grid.toggleClass('is-list',$(this).data('view')==='list');});
 $(document).on('click','.save-job',function(){const saved=$(this).toggleClass('is-saved').hasClass('is-saved');$(this).attr('aria-pressed',String(saved)).attr('title',saved?'Remove saved job':'Save job');});
 $(document).on('click','.share-job',function(e){e.stopPropagation();const $m=$(this).siblings('.share-menu');$('.share-menu').not($m).prop('hidden',true);$m.prop('hidden',!$m.prop('hidden'));$(this).attr('aria-expanded',String(!$m.prop('hidden')));});
 $(document).on('click',e=>{if(!$(e.target).closest('.share-wrap').length)$('.share-menu').prop('hidden',true);});
 function data($c){const title=$c.find('h3').text().trim(),u=new URL(window.location.href);u.searchParams.set('job',$c.data('id'));return{title,text:`Check out this job opportunity: ${title}`,url:u.toString()};}
 async function copy(text){try{await navigator.clipboard.writeText(text);window.alert('Job link copied.');}catch(e){window.prompt('Copy this job link:',text);}}
 $(document).on('click','.copy-job',function(){copy(data($(this).closest('.job-card')).url);});
 $(document).on('click','.share-whatsapp',function(){const d=data($(this).closest('.job-card'));window.open(`https://wa.me/?text=${encodeURIComponent(d.text+' '+d.url)}`,'_blank','noopener');});
 $(document).on('click','.share-linkedin',function(){const d=data($(this).closest('.job-card'));window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(d.url)}`,'_blank','noopener');});
 $(document).on('click','.share-email',function(){const d=data($(this).closest('.job-card'));window.location.href=`mailto:?subject=${encodeURIComponent(d.title)}&body=${encodeURIComponent(d.text+' '+d.url)}`;});
 $(document).on('click','.btn-view',function(){window.alert(`Job details page for “${$(this).data('job')}” will open here once the job details route is connected.`);});
 $(document).on('click','.btn-apply',function(){window.alert(`Application flow for “${$(this).data('job')}” will be connected when the jobs and applications backend is available.`);});
});
