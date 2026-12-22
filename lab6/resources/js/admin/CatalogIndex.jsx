import {useEffect,useRef,useState} from 'react';
import {requestJson,mutate} from './api';
import Modal from './Modal';
import RequestMessage from './RequestMessage';
import DeleteProductModal from './DeleteProductModal';

export default function CatalogIndex({products=false,Form}) {
  const url=products?'/api/products':'/api/categories';
  const [page,setPage]=useState(1);
  const [revision,reload]=useState(0);
  const [list,setList]=useState(null);
  const [categories,setCategories]=useState([]);
  const [loading,setLoading]=useState(true);
  const [readError,setReadError]=useState('');
  const [notice,setNotice]=useState('');
  const [session,setSession]=useState(null);
  const [values,setValues]=useState({});
  const [errors,setErrors]=useState({});
  const [error,setError]=useState('');
  const [busy,setBusy]=useState(false);
  const lock=useRef(false);
  const heading=useRef(null);
  const focusAfterDelete=useRef(false);
  useEffect(()=>{
    const controller=new AbortController();
    setLoading(true);
    setReadError('');
    Promise.all([requestJson(products?url+'?page='+page:url,controller.signal),
      products?requestJson('/api/categories',controller.signal):null])
      .then(([data,options])=>{
        if(controller.signal.aborted)return;
        const last=data.meta?.last_page??1;
        if(page>last){setPage(last);return;}
        if(page>1&&!data.data.length){setPage(page-1);return;}
        setList(data);
        if(options)setCategories(options.data);
      })
      .catch(err=>{if(!controller.signal.aborted)setReadError(err.message);})
      .finally(()=>{if(!controller.signal.aborted)setLoading(false);});
    return ()=>controller.abort();
  },[page,revision,products,url]);
  useEffect(()=>{
    if(!loading&&focusAfterDelete.current){heading.current.focus();focusAfterDelete.current=false;}
  },[loading]);

  function open(mode,item){
    setErrors({});
    setError('');
    const keys=products?['title','slug','category_id','price']:['name','slug'];
    setValues(Object.fromEntries(keys.map(key=>[key,item?.[key]??''])));
    setSession({mode,item});
  }
  async function save(event){
    event?.preventDefault();
    if(lock.current)return;
    lock.current=true;
    setBusy(true);
    setError('');
    setErrors({});
    const {mode,item}=session;
    const method={create:'POST',edit:'PATCH',delete:'DELETE'}[mode];
    const defaults={operation:'Оренда',currency:'₴/доба',short_description:values.title,description:values.title,
      image:'images/catalog-atlas.png',contact_name:'АвтоДоба',contact_phone:'+380000000000',
      contact_email:'catalog@example.com',status:'Активне',published_at:new Date().toISOString().slice(0,10),
      attributes:{Джерело:'Адмінпанель'}};
    const payload=mode==='create'&&products?{...defaults,...values}:values;
    try{
      await mutate(item?url+'/'+item.id:url,method,mode==='delete'?undefined:payload);
      focusAfterDelete.current=mode==='delete';
      setNotice(mode==='delete'?'Автомобіль видалено.':'Зміни збережено.');
      setSession(null);
      setLoading(true);
      reload(value=>value+1);
    }catch(err){
      if(err.errors&&Object.keys(err.errors).some(key=>key in values)){
        setErrors(err.errors);
        if(Object.keys(err.errors).some(key=>!(key in values)))setError(err.message);
      }else setError(err.message);
    }finally{lock.current=false;setBusy(false);}
  }

  const rows=list?.data??[];
  const meta=list?.meta;
  const close=()=>{if(!lock.current)setSession(null);};
  const modal={busy,onClose:close,fallback:heading};
  return <section>
    <div className="index-heading"><h2 tabIndex={-1} ref={heading}>{products?'Автомобілі':'Список категорій'}</h2>
      <button className="action" disabled={products&&!categories.length} onClick={()=>open('create')}>{products?'Додати автомобіль':'Додати категорію'}</button></div>
    {notice&&<p role="status">{notice}</p>}
    {readError&&<div className="index-heading"><RequestMessage error={notice?'Оновіть список. '+readError:readError}/><button onClick={()=>reload(n=>n+1)}>Оновити список</button></div>}
    {loading&&<RequestMessage loading/>}
    {!loading&&!readError&&!rows.length&&<RequestMessage empty="Список порожній."/>}
    {!!rows.length&&<div className="data-panel__scroll" tabIndex={0} aria-label="Таблиця"><table className={'admin-table '+(products?'':'admin-table--categories')}><thead><tr>
      {(products?['ID','Назва','Категорія','Операція','Ціна','Дії']:['ID','Назва','Slug','Дії']).map(text=><th scope="col" key={text}>{text}</th>)}
    </tr></thead><tbody>{rows.map(item=><tr key={item.id}><td>{item.id}</td><td>{item.title??item.name}</td>
      {products?<><td>{item.category}</td><td>{item.operation}</td><td>{item.price} {item.currency}</td></>:<td>{item.slug}</td>}
      <td><div className="row-actions"><button onClick={()=>open('edit',item)}>Редагувати</button>{products&&<button onClick={()=>open('delete',item)}>Видалити</button>}</div></td></tr>)}
    </tbody></table></div>}
    {meta&&<nav className="pagination" aria-label="Сторінки позицій"><button disabled={loading||page<=1} onClick={()=>setPage(page-1)}>Назад</button>
      <span>{page} / {meta.last_page}</span><button disabled={loading||page>=meta.last_page} onClick={()=>setPage(page+1)}>Далі</button></nav>}
    {session?.mode==='delete'&&<DeleteProductModal {...modal} item={session.item} error={error} onDelete={()=>save()}/>}
    {session&&session.mode!=='delete'&&<Modal {...modal} title={(session.mode==='create'?'Створення':'Редагування')+(products?' автомобіля':' категорії')}
      footer={<><button disabled={busy} onClick={close}>Скасувати</button><button className="action" type="submit" form="catalog-form" disabled={busy}>{busy?'Збереження…':'Зберегти'}</button></>}>
      {error&&<p role="alert">{error}</p>}
      <Form id="catalog-form" values={values} errors={errors} categories={categories} busy={busy}
        onChange={event=>{const {name,value}=event.target;setValues(previous=>({...previous,[name]:value}));}}
        onSubmit={save}/>
    </Modal>}
  </section>;
}
