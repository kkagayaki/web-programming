import {useApi} from './api';
import RequestMessage from './RequestMessage';
function MetricCard({label,value}) {
  return <section className="rounded-xl border border-admin-line bg-admin-surface p-6"><h2>{label}</h2><p className="mt-2 text-4xl font-semibold">{value}</p></section>;
}
export default function Dashboard() {
  const state=useApi('/api/products','/api/categories');
  if (!state.result) return <RequestMessage {...state}/>;
  return <div className="grid gap-4 sm:grid-cols-2"><MetricCard label="Усього позицій" value={state.result.meta.total}/><MetricCard label="Категорій" value={state.second.data.length}/></div>;
}
