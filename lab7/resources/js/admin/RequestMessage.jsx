export default function RequestMessage({loading,error,empty}) {
  return <p role={error?'alert':'status'} className="rounded-xl border border-admin-line bg-admin-surface p-5">{loading?'Завантаження…':error || empty}</p>;
}
