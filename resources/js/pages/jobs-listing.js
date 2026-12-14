import $ from 'jquery';
$(function () {
 const $page=$('#jobsPage'); if(!$page.length)return;
 const $cards=$('.job-card'),$grid=$('#jobsGrid'),$panel=$('#filterPanel'),$backdrop=$('#jfBackdrop'),SKILLS_SHOWN=8;
 const chips=g=>$(`.jf-chips[data-group="${g}"] .jf-chip`),on=g=>chips(g).filter('.is-on'),num=(el,k)=>Number(el.getAttribute('data-'+k))||0;
 const sorters={recent:(a,b)=>num(a,'days')-num(b,'days'),salary_desc:(a,b)=>num(b,'sal-max')-num(a,'sal-max'),salary_asc:(a,b)=>num(a,'sal-min')-num(b,'sal-min'),vacancies:(a,b)=>num(b,'vac')-num(a,'vac')};

 // skills: top few chips by default; typing in "Search skills" searches all of them
 function renderSkills(){
  const q=($('#skillSearch').val()||'').toLowerCase().trim();let shown=0;
  chips('skills').each(function(i){const $c=$(this),match=String($c.data('value')).toLowerCase().includes(q),show=q?match:(i<SKILLS_SHOWN||$c.hasClass('is-on'));$c.prop('hidden',!show);if(show)shown++;});
  $('#skillEmpty').prop('hidden',shown>0);
 }

 function activeCount(){
  return ($('#jobSearch').val().trim()?1:0)+(($('#locationFilter').val()||'').trim()?1:0)+($('#workFilter').val()!=='all'?1:0)+(($('#postedFilter').val()&&($('#postedFilter').val()!=='custom'||$('#dateFrom').val()||$('#dateTo').val()))?1:0)+($('#openingsFilter').val()?1:0)+on('exp').length+(($('#salaryMin').val()||$('#salaryMax').val())?1:0)+on('skills').length+on('type').length;
 }

 function filterJobs(){
  syncDd();
  const q=($('#jobSearch').val()||'').toLowerCase().trim(),words=q.split(/\s+/).filter(Boolean),loc=($('#locationFilter').val()||'').toLowerCase().trim(),
   custom=$('#postedFilter').val()==='custom',fromV=$('#dateFrom').val(),toV=$('#dateTo').val(),
   fromT=fromV?new Date(fromV+'T00:00:00').getTime():-Infinity,toT=toV?new Date(toV+'T00:00:00').getTime():Infinity,
   todayT=(()=>{const d=new Date();d.setHours(0,0,0,0);return d.getTime();})(),
   types=on('type').map((_,e)=>$(e).data('value')).get(),
   skills=on('skills').map((_,e)=>String($(e).data('value')).toLowerCase()).get(),
   exps=on('exp').get().map(e=>[Number(e.dataset.min),Number(e.dataset.max)]), // plain map: jQuery .map would flatten the pairs
   min=Number($('#salaryMin').val())||0,max=Number($('#salaryMax').val())||Infinity,
   work=$('#workFilter').val(),posted=Number($('#postedFilter').val())||Infinity,openings=Number($('#openingsFilter').val())||0,
   sort=$('#sortBy').val()||'recent';let visible=0;
  $cards.each(function(){
   const $c=$(this),jobSkills=String($c.attr('data-skills')).split('|'),eMin=num(this,'exp-min'),eMax=num(this,'exp-max');
   const hay=String($c.attr('data-search')),ok=(!words.length||words.every(w=>hay.includes(w)))
    &&(!loc||String($c.attr('data-location')).toLowerCase().includes(loc))
    &&(work==='all'||$c.data('work')===work)
    &&(num(this,'days')<=posted)
    &&(!custom||((t)=>t>=fromT&&t<=toT)(todayT-num(this,'days')*864e5))
    &&(num(this,'vac')>=openings)
    &&(!types.length||types.includes($c.data('type')))
    &&(!skills.length||skills.some(s=>jobSkills.includes(s)))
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
  $('#applyFilters').text(visible===1?'Show 1 job':`Show ${visible} jobs`);
 }

 // chips: sort is single choice, experience / skills / job type allow several
 $panel.on('click','.jf-chip',function(){
  const $c=$(this),$g=$c.closest('.jf-chips');
  const s=!$c.hasClass('is-on');$c.toggleClass('is-on',s).attr('aria-pressed',String(s));
  filterJobs();
 });
 $('#skillSearch').on('input',renderSkills);
 $('#jobSearch,#locationFilter,#workFilter,#postedFilter,#dateFrom,#dateTo,#openingsFilter,#sortBy').on('input change',filterJobs);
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
 $('#skillSearch').on('keydown',function(e){ if(e.key==='Enter'){ e.preventDefault(); } });

 function clearFilters(){
  $('#jobSearch,#skillSearch,.hd-search input').val('');$('#locationFilter').val('');$('#workFilter').val('all');$('#postedFilter,#openingsFilter,#dateFrom,#dateTo').val('');$('#salaryMin,#salaryMax').val('');
  ['exp','skills','type'].forEach(g=>chips(g).removeClass('is-on').attr('aria-pressed','false'));
  renderSkills();filterJobs();
 }
 function resetAll(){
  clearFilters();
  $('#sortBy').val('recent');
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
  $('#customDates').prop('hidden',$('#postedFilter').val()!=='custom');
  $('#locationClear').prop('hidden',!($('#locationFilter').val()||'').length);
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
  closeDd();if(was)return;
  const $m=$dd.find('.jf-dd-menu').prop('hidden',false);
  $dd.addClass('is-open');$(this).attr('aria-expanded','true');
  const room=$panel[0].getBoundingClientRect().bottom-this.getBoundingClientRect().bottom;
  $dd.toggleClass('up',room<$m.outerHeight()+12);
  const on=$m.find('.is-on')[0];if(on)$m.scrollTop(on.offsetTop-$m.height()/2+on.offsetHeight/2);
 });
 $(document).on('click','.jf-dd .jf-dd-item',function(){
  const $dd=$(this).closest('.jf-dd');
  $dd.prevAll('select').first().val($(this).attr('data-v')).trigger('change');
  closeDd();syncDd();$dd.find('.jf-dd-btn').trigger('focus');
 });
 $(document).on('click',e=>{if(!$(e.target).closest('.jf-dd').length)closeDd();});

 // ---- location: type to search + suggestions ----
 const $loc=$('#locationFilter'),$locList=$('#locationList'),LOCS=JSON.parse($loc.attr('data-options')||'[]'),esc=t=>$('<div>').text(t).html();
 const todayISO=new Date(Date.now()-new Date().getTimezoneOffset()*6e4).toISOString().slice(0,10);
 $('#dateFrom,#dateTo').attr('max',todayISO);
 function showLoc(){
  const q=($loc.val()||'').trim().toLowerCase(),hits=LOCS.filter(l=>!q||l.toLowerCase().includes(q));
  $locList.empty();
  if(!hits.length)$locList.append('<li class="jf-dd-empty"><i class="bi bi-emoji-neutral"></i>No matching location</li>');
  hits.slice(0,8).forEach(l=>{
   const i=q?l.toLowerCase().indexOf(q):-1,html=i<0?esc(l):esc(l.slice(0,i))+'<mark>'+esc(l.slice(i,i+q.length))+'</mark>'+esc(l.slice(i+q.length));
   $locList.append($('<li class="jf-dd-item" role="option" tabindex="-1"><i class="bi bi-geo-alt"></i><span></span></li>').attr('data-v',l).find('span').html(html).end());
  });
  closeDd();$locList.prop('hidden',false);$loc.attr('aria-expanded','true');
 }
 function hideLoc(){$locList.prop('hidden',true);$loc.attr('aria-expanded','false');}
 $loc.on('focus input',showLoc).on('keydown',function(e){
  if(e.key==='ArrowDown'){e.preventDefault();if($locList.prop('hidden'))showLoc();$locList.find('.jf-dd-item').first().trigger('focus');}
  else if(e.key==='Escape'&&!$locList.prop('hidden')){e.stopPropagation();hideLoc();}
  else if(e.key==='Enter'){e.preventDefault();hideLoc();filterJobs();}
 });
 $locList.on('keydown',function(e){
  const $i=$locList.find('.jf-dd-item'),k=$i.index(document.activeElement);
  if(e.key==='ArrowDown'){e.preventDefault();$i.eq(Math.min(k+1,$i.length-1)).trigger('focus');}
  else if(e.key==='ArrowUp'){e.preventDefault();if(k<=0)$loc.trigger('focus');else $i.eq(k-1).trigger('focus');}
  else if(e.key==='Enter'||e.key===' '){e.preventDefault();$i.eq(k).trigger('click');}
  else if(e.key==='Escape'){e.stopPropagation();hideLoc();$loc.trigger('focus');}
 });
 $locList.on('click','.jf-dd-item',function(){$loc.val($(this).attr('data-v'));hideLoc();filterJobs();});
 $('#locationClear').on('click',function(){$loc.val('').trigger('focus');filterJobs();});
 $(document).on('click',e=>{if(!$(e.target).closest('.jf-combo').length)hideLoc();});

 renderSkills();filterJobs();
 $('[data-view]').on('click',function(){$('[data-view]').removeClass('is-active');$(this).addClass('is-active');$grid.toggleClass('is-list',$(this).data('view')==='list');});
 $(document).on('click','.save-job',function(){const saved=$(this).toggleClass('is-saved').hasClass('is-saved');$(this).attr('aria-pressed',String(saved)).attr('title',saved?'Remove saved job':'Save job');});
 $(document).on('click','.share-job',function(e){e.stopPropagation();const $m=$(this).siblings('.share-menu');$('.share-menu').not($m).prop('hidden',true);$m.prop('hidden',!$m.prop('hidden'));$(this).attr('aria-expanded',String(!$m.prop('hidden')));});
 $(document).on('click',e=>{if(!$(e.target).closest('.share-wrap').length)$('.share-menu').prop('hidden',true);});
 function data($c){const title=$c.find('h3').text().trim(),u=new URL(window.location.href);u.searchParams.set('job',$c.data('id'));return{title,text:`Check out this job opportunity: ${title}`,url:u.toString()};}
 async function copy(text){try{await navigator.clipboard.writeText(text);window.alert('Job link copied.');}catch(e){window.prompt('Copy this job link:',text);}}
 $(document).on('click','.copy-job',function(){copy(data($(this).closest('.job-card')).url);});
 $(document).on('click','.share-whatsapp',function(){const d=data($(this).closest('.job-card'));window.open(`https://wa.me/?text=${encodeURIComponent(d.text+' '+d.url)}`,'_blank','noopener');});
 $(document).on('click','.share-linkedin',function(){const d=data($(this).closest('.job-card'));window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(d.url)}`,'_blank','noopener');});
 $(document).on('click','.share-email',function(){const d=data($(this).closest('.job-card'));window.location.href=`mailto:?subject=${encodeURIComponent(d.title)}&body=${encodeURIComponent(d.text+' '+d.url)}`;});
 $(document).on('click','.btn-apply',function(){window.alert(`Application flow for “${$(this).data('job')}” will be connected when the jobs and applications backend is available.`);});
});
