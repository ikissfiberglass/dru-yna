function startUI(){
 const $=s=>document.querySelector(s)
 const all=s=>document.querySelectorAll(s)
 const english = document.documentElement.lang === 'en'
 const label = (pl, en) => english ? en : pl
 const categories = {
  body: label('Ciało', 'Body'),
  activity: label('Aktywność', 'Activity'),
  habits: label('Codzienne nawyki', 'Daily habits')
 }
 const variables = [
  {category:'body',name:label('Masa ciała','Body weight'),unit:'kg',goal:72,color:'#51bc88',values:[77,76.4,76.6,75.8,75.3,75.6,75,74.8,74.1,74.3,73.8,73.5]},
  {category:'body',name:label('Obwód talii','Waist circumference'),unit:'cm',goal:80,color:'#a28af2',values:[89,88,87,86,86.5,85,84.5,84]},
  {category:'activity',name:label('Bieg','Running'),unit:'km',goal:10,color:'#ef9956',values:[3,4,3.8,5.2,6,6.8,7.5]},
  {category:'activity',name:label('Spacer','Walking'),unit:'km'},
  {category:'activity',name:label('Jazda na rowerze','Cycling'),unit:'km'},
  {category:'activity',name:label('Czas treningu','Workout duration'),unit:'min'},
  {category:'habits',name:label('Sen','Sleep'),unit:'h'},
  {category:'habits',name:label('Wypita woda','Water intake'),unit:'l'}
 ]
 const day=offset=>{
  const d=new Date()
  d.setDate(d.getDate()-offset)
  return [d.getFullYear(),String(d.getMonth()+1).padStart(2,'0'),String(d.getDate()).padStart(2,'0')].join('-')
 }
 const date=s=>s.split('-').reverse().join('.')
 const num=n=>n.toLocaleString(label('pl-PL','en-GB'),{maximumFractionDigits:2})
 const rows=[]
 variables.forEach((v,i)=>{
  v.values?.forEach((value,k)=>rows.push({i,value,date:day((v.values.length-1-k)*2+i)}))
 })
 const category = $('#category')
 const type = $('#type')
 const metric = $('#metric')
 for (const [key, name] of Object.entries(categories)) {
  category.add(new Option(name, key))
  const group = document.createElement('optgroup')
  group.label = name
  variables.forEach((variable, index)=>{
   if (variable.category === key) group.append(new Option(variable.name, index))
  })
  metric.append(group)
 }
 $('#today').textContent=new Date().toLocaleDateString('pl-PL',{weekday:'long',day:'numeric',month:'long'})
 const items=i=>rows.filter(r=>r.i===i)
 let page='panel'
 function chart(){
  const i=Number($('#metric').value), v=variables[i], data=items(i).reverse()
  if(!data.length){$('#chart').textContent=label('Brak pomiarów','No measurements yet');return}
  const numbers=data.map(r=>r.value)
  const low=Math.min(...numbers), high=Math.max(...numbers)
  const points=numbers.map((n,k)=>[2+596*k/Math.max(1,data.length-1),high===low?85:150-130*(n-low)/(high-low)])
  const last=points.at(-1)
  $('#chart').innerHTML=`<b>${num(numbers.at(-1))} ${v.unit}</b> <small> · ostatni wynik</small>
  <svg viewBox="0 0 600 170" preserveAspectRatio="none" role="img" aria-label="${v.name}, od ${num(numbers[0])} do ${num(numbers.at(-1))} ${v.unit}">
  <defs><linearGradient id="shade" x2="0" y2="1"><stop stop-color="#bafb70" stop-opacity=".35"/><stop offset="1" stop-color="#bafb70" stop-opacity="0"/></linearGradient></defs>
  <path d="M0 20H600M0 85H600M0 150H600" stroke="#416159" stroke-dasharray="4 6"/>
  <polygon points="2,170 ${points.join(' ')} ${last[0]},170" fill="url(#shade)"/>
  <polyline points="${points.join(' ')}" fill="none" stroke="#bcf56b" stroke-width="3" vector-effect="non-scaling-stroke" stroke-linejoin="round"/>
  ${points.map(([x,y],k)=>`<circle cx="${x}" cy="${y}" r="5" fill="#bcf56b"><title>${date(data[k].date)} · ${num(numbers[k])} ${v.unit}</title></circle>`).join('')}</svg>
  <div class="row"><small>${date(data[0].date)}</small><small>${date(data.at(-1).date)}</small></div>`
 }
 function render(){
  rows.sort((a,b)=>b.date.localeCompare(a.date))
  $('#metrics').innerHTML=''
  $('#targets').innerHTML=''
  variables.forEach((v,i)=>{
   const [latest, previous] = items(i)
   if (!latest) return

   const now = latest.value
   let summary = label('Pierwszy pomiar','First measurement')
   if (previous) {
    const diff = now - previous.value
    summary = (diff > 0 ? '+' : '') + num(diff) + ' ' + v.unit + ' ' + label('od poprzedniego wpisu','since the last entry')
   }
   $('#metrics').innerHTML+=`<a class="tile" href="#wykresy" data-index="${i}">${v.name} ↗<b>${num(now)} ${v.unit}</b><span>${summary}</span></a>`

   if (v.goal === undefined) return
   const start = v.values[0]
   const percent = Math.round(100 * Math.min(1, Math.max(0, (now - start) / (v.goal - start))))
   $('#targets').innerHTML+=`<div><div class="row"><strong>${v.name}</strong><b>${percent}%</b></div>
   <progress style="--tone:${v.color}" aria-label="${v.name}" max="100" value="${percent}"></progress>
   <small>${num(now)} ${v.unit} · cel ${v.goal} ${v.unit}</small></div>`
  })
  $('#records').innerHTML=rows.slice(0,page==='panel'?4:rows.length).map(r=>`<div class="record"><span>${variables[r.i].name}</span><small>${date(r.date)}</small><b>${num(r.value)} ${variables[r.i].unit}</b></div>`).join('')
  chart()
 }
 const titles={panel:'Twój panel',pomiary:'Pomiary',wykresy:'Wykresy',cele:'Cele',ustawienia:'Ustawienia'}
 function navigate(){
  const hash=location.hash.slice(1)
  page=Object.hasOwn(titles,hash)?hash:'panel'
  $('h1').textContent=titles[page]
  document.title=titles[page]+' · Wykresix'
  all('nav a').forEach(a=>{
   if(a.hash==='#'+page)a.setAttribute('aria-current','page')
   else a.removeAttribute('aria-current')
  })
  $('#metrics').hidden=page!=='panel'
  $('#grid').hidden=!['panel','cele','wykresy'].includes(page)
  $('#plot').hidden=page==='cele'
  $('#goals').hidden=page==='wykresy'
  $('#history').hidden=!['panel','pomiary'].includes(page)
  $('#settings').hidden=page!=='ustawienia'
  $('#add').hidden=page==='ustawienia'
  all('section a').forEach(a=>a.hidden=page!=='panel')
  render()
  window.scrollTo(0,0)
 }
 $('#metrics').onclick=e=>{
  const tile=e.target.closest('a')
  if(tile) $('#metric').value=tile.dataset.index
 }
 $('#metric').onchange=chart
 window.addEventListener('hashchange',navigate)
 function updateUnit() {
  $('#unit').textContent = variables[Number(type.value)].unit
 }
 function updateTypes() {
  type.replaceChildren()
  variables.forEach((variable, index)=>{
   if (variable.category === category.value) type.add(new Option(variable.name, index))
  })
 }
 category.onchange = ()=>{
  updateTypes()
  updateUnit()
 }
 type.onchange = updateUnit
 $('#add').onclick=()=>{
  category.value = variables[Number(metric.value)].category
  updateTypes()
  type.value = metric.value
  updateUnit()
  $('#date').value=$('#date').max=day(0)
  $('#value').value=''
  $('dialog').showModal()
 }
 $('#close').onclick=()=>$('dialog').close()
 let timer
 $('#entry').onsubmit=e=>{
  e.preventDefault()
  const i=Number(type.value)
  rows.unshift({i,date:$('#date').value,value:$('#value').valueAsNumber})
  $('#metric').value=i
  $('dialog').close()
  render()
  $('#notice').textContent=label('Dodano pomiar','Measurement added')
  clearTimeout(timer)
  timer=setTimeout(()=>$('#notice').textContent='',2400)
 }
 function theme(mode,save=true){
  document.documentElement.dataset.theme=mode
  $('#theme').textContent=mode==='light'?'☾':'☀'
  $('#theme').title=mode==='light'?'Włącz ciemny motyw':'Włącz jasny motyw'
  all('[data-mode]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.mode===mode)))
  if(save)try{localStorage.setItem('wykresix.theme',mode)}catch{}
 }
 let mode=matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light'
 try{mode=localStorage.getItem('wykresix.theme')||mode}catch{}
 theme(mode,false)
 $('#theme').onclick=()=>theme(document.documentElement.dataset.theme==='dark'?'light':'dark')
 all('[data-mode]').forEach(b=>b.onclick=()=>theme(b.dataset.mode))
 navigate()
 
}

startUI()
