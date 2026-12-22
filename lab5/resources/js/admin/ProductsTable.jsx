import {useState} from 'react';
import {useApi} from './api';
import RequestMessage from './RequestMessage';
function ProductRow({item}) {
  return <tr className="border-t border-admin-line"><td className="px-4 py-3">{item.id}</td><td className="px-4 py-3">{item.title}</td><td className="px-4 py-3">{item.category}</td><td className="px-4 py-3">{item.operation}</td><td className="px-4 py-3">{item.price + ' ' + item.currency}</td></tr>;
}
function Pagination({meta,onChange}) {
  return <nav aria-label="Сторінки позицій" className="mt-4 flex flex-wrap items-center gap-4">
    <button className="rounded border px-3 py-2 disabled:opacity-40" disabled={meta.current_page<=1} onClick={() => onChange(meta.current_page-1)}>Назад</button>
    <span>{meta.current_page} / {meta.last_page}</span>
    <button className="rounded border px-3 py-2 disabled:opacity-40" disabled={meta.current_page>=meta.last_page} onClick={() => onChange(meta.current_page+1)}>Далі</button>
  </nav>;
}
export default function ProductsTable() {
  const [page,setPage]=useState(1);
  const state=useApi('/api/products?page='+page);
  if (!state.result?.data.length) return <RequestMessage {...state} empty="Список порожній."/>;
  return <><div tabIndex={0} aria-label="Таблиця" className="max-w-full overflow-x-auto rounded-xl border border-admin-line bg-admin-surface"><table className="w-full min-w-[560px] text-left"><thead><tr><th scope="col" className="px-4 py-3">ID</th><th scope="col" className="px-4 py-3">Назва</th><th scope="col" className="px-4 py-3">Категорія</th><th scope="col" className="px-4 py-3">Операція</th><th scope="col" className="px-4 py-3">Ціна</th></tr></thead><tbody>{state.result.data.map(item => <ProductRow key={item.id} item={item}/>)}</tbody></table></div><Pagination meta={state.result.meta} onChange={setPage}/></>;
}
