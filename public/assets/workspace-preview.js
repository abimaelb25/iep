const examples = [
 { id: '1', title: 'Satisfação com o atendimento', kind: 'Satisfação', state: 'published', count: 186, date: 'Exemplo · coleta online' },
 { id: '2', title: 'Juventude e oportunidades de trabalho', kind: 'Acadêmica', state: 'published', count: 62, date: 'Exemplo · trabalho de campo' },
 { id: '3', title: 'Hábitos de consumo da comunidade', kind: 'Mercado', state: 'draft', count: 0, date: 'Exemplo · instrumento em preparação' },
 { id: '4', title: 'Avaliação de atividade de extensão', kind: 'Acadêmica', state: 'closed', count: 0, date: 'Exemplo · coleta encerrada' },
];
let surveys = [...examples];
const names = { published: 'Em coleta', draft: 'Rascunho', closed: 'Encerrada' };
const list = document.getElementById('research-items');
const search = document.getElementById('search');
const status = document.getElementById('status-filter');
const dialog = document.getElementById('survey-dialog');
const form = document.getElementById('survey-form');
const titleInput = document.getElementById('survey-title');
const toast = document.getElementById('toast');
let toastTimeout;
function notify(message) { toast.textContent = message; toast.hidden = false; clearTimeout(toastTimeout); toastTimeout = setTimeout(() => { toast.hidden = true; }, 5000); }
function text(tag, className, value) { const el = document.createElement(tag); el.className = className; el.textContent = value; return el; }
function render() {
 const term = search.value.trim().toLocaleLowerCase('pt-BR');
 const filtered = surveys.filter(s => (!status.value || s.state === status.value) && s.title.toLocaleLowerCase('pt-BR').includes(term));
 list.replaceChildren();
 filtered.forEach(s => {
   const row = document.createElement('article'); row.className = 'research-row';
   const icon = text('span', 'research-icon', '▤'); icon.setAttribute('aria-hidden', 'true');
   const details = document.createElement('div'); details.className = 'research-details';
   details.append(text('h3', '', s.title), text('p', '', s.kind + ' · ' + s.date));
   const badge = text('span', 'badge badge-' + s.state, names[s.state]);
   const button = text('button', 'row-button', 'Ver resumo'); button.type = 'button';
   button.setAttribute('aria-label', 'Ver resumo de ' + s.title);
   button.addEventListener('click', () => { notify(s.title + ': ' + names[s.state].toLowerCase() + '. O editor completo será integrado na próxima etapa.'); });
   row.append(icon, details, badge, button); list.append(row);
 });
 if (!filtered.length) { const empty = text('div', 'empty-state', 'Nenhuma pesquisa encontrada. Tente outro título ou situação.'); list.append(empty); }
 document.getElementById('list-summary').textContent = filtered.length + (filtered.length === 1 ? ' pesquisa exibida' : ' pesquisas exibidas');
 document.getElementById('draft-count').textContent = String(surveys.filter(s => s.state === 'draft').length);
}
search.addEventListener('input', render); status.addEventListener('change', render);
document.querySelectorAll('[data-filter]').forEach(b => b.addEventListener('click', () => { status.value = b.dataset.filter; search.value = ''; render(); document.getElementById('pesquisas').scrollIntoView({ behavior: 'auto' }); }));
const openButton = document.getElementById('new-survey');
openButton.addEventListener('click', () => { form.reset(); document.getElementById('form-error').textContent = ''; dialog.showModal(); titleInput.focus(); });
function close() { dialog.close(); openButton.focus(); }
document.getElementById('cancel-dialog').addEventListener('click', close); document.getElementById('close-dialog').addEventListener('click', close);
dialog.addEventListener('close', () => openButton.focus());
form.addEventListener('submit', e => {
 e.preventDefault(); const title = titleInput.value.trim();
 if (!title) { document.getElementById('form-error').textContent = 'Informe o título da pesquisa.'; titleInput.focus(); return; }
 surveys.unshift({ id: String(Date.now()), title, kind: document.getElementById('survey-kind').value, state: 'draft', count: 0, date: 'Rascunho apenas nesta aba' });
 status.value = ''; search.value = ''; render(); close(); notify('Rascunho de teste criado nesta aba. Nenhuma pesquisa foi publicada.');
});
render();
