import $ from 'jquery';
$(function () {
 const $page=$('#jobsPage'); if(!$page.length)return; const $cards=$('.job-card'),$grid=$('#jobsGrid'); let quickType='all';
 function filterJobs(){const q=($('#jobSearch').val()||'').toLowerCase().trim(),type=$('#typeFilter').val(),work=$('#workFilter').val(),loc=$('#locationFilter').val();let visible=0;$cards.each(function(){const $c=$(this),ok=(!q||String($c.data('search')).includes(q))&&(type==='all'||$c.data('type')===type)&&(work==='all'||$c.data('work')===work)&&(loc==='all'||$c.data('location')===loc)&&(quickType==='all'||$c.data('type')===quickType||(quickType==='Remote'&&$c.data('work')==='Remote'));$c.toggle(ok);if(ok)visible++;});if($('#sortFilter').val()==='title')$cards.get().sort((a,b)=>String($(a).data('title')).localeCompare(String($(b).data('title')))).forEach(c=>$grid.append(c));$('#resultCount,#showingCount').text(visible);$('#jobsEmpty').prop('hidden',visible!==0);$grid.toggle(visible>0);}
 $('#jobSearch,#typeFilter,#workFilter,#locationFilter,#sortFilter').on('input change',filterJobs);
 // header search box se aaya ?q=... jobs page ke search me bhar do
 { const q=new URLSearchParams(window.location.search).get('q'); if(q){ $('#jobSearch').val(q); filterJobs(); } }
 $('.quick-chip').on('click',function(){$('.quick-chip').removeClass('is-active');$(this).addClass('is-active');quickType=$(this).data('quick');filterJobs();});
 function reset(){ $('#jobSearch').val('');$('#typeFilter,#workFilter,#locationFilter').val('all');$('#sortFilter').val('recent');quickType='all';$('.quick-chip').removeClass('is-active').first().addClass('is-active');filterJobs(); }
 $('#resetFilters,#emptyReset').on('click',reset);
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
