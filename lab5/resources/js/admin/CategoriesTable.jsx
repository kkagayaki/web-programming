
import {useApi} from './api';
import RequestMessage from './RequestMessage';
function CategoryRow({item}) {
  return <tr className="border-t border-admin-line"><td className="px-4 py-3">{item.id}</td><td className="px-4 py-3">{item.name}</td><td className="px-4 py-3">{item.slug}</td></tr>;
}

export default function CategoriesTable() {

  const state=useApi('/api/categories');
  if (!state.result?.data.length) return <RequestMessage {...state} empty="Список порожній."/>;
  return <><div tabIndex={0} aria-label="Таблиця" className="max-w-full overflow-x-auto rounded-xl border border-admin-line bg-admin-surface"><table className="w-full min-w-[560px] text-left"><thead><tr><th scope="col" className="px-4 py-3">ID</th><th scope="col" className="px-4 py-3">Назва</th><th scope="col" className="px-4 py-3">Slug</th></tr></thead><tbody>{state.result.data.map(item => <CategoryRow key={item.id} item={item}/>)}</tbody></table></div></>;
}
