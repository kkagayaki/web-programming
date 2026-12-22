export default function Fields({id,fields,values,errors,onChange,onSubmit,busy,categories}) {
  return <form id={id} onSubmit={onSubmit}><fieldset disabled={busy}>
    {fields.map(([name,label,type])=><label key={name}>{label}
      {type==='select' ? <select name={name} required value={values[name]} onChange={onChange} aria-invalid={Boolean(errors[name])}>
        <option value="">Оберіть категорію</option>{categories.map(item=><option value={item.id} key={item.id}>{item.name}</option>)}
      </select> : <input name={name} type={type||'text'} required value={values[name]} onChange={onChange}
        min={type==='number'?0:undefined} step={type==='number'?'0.01':undefined} aria-invalid={Boolean(errors[name])}/>}
      {errors[name] && <span role="alert">{errors[name].join(' ')}</span>}
    </label>)}
  </fieldset></form>;
}
