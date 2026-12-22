function accessError(status) {
  if (status === 401 || status === 419) return 'Сеанс завершився. Увійдіть знову на сторінці /login.';
  if (status === 403) return 'Для цієї дії потрібні права редактора.';
}
import {useEffect,useState} from 'react';
export async function requestJson(url, signal) {
  const response = await fetch(url, {signal, credentials:'same-origin', headers:{Accept:'application/json'}});
  if (!response.ok) throw new Error(accessError(response.status) || `Сервер повернув статус ${response.status}.`);
  return response.json();
}
export function useApi(url, secondUrl) {
  const [state,setState] = useState({loading:true});
  useEffect(() => {
    const controller = new AbortController();
    setState({loading:true});
    Promise.all([url,secondUrl].filter(Boolean).map(address => requestJson(address,controller.signal)))
      .then(([result,second]) => { if (!controller.signal.aborted) setState({result,second}); })
      .catch(error => { if (!controller.signal.aborted) setState({error:error.message}); });
    return () => controller.abort();
  },[url,secondUrl]);
  return state;
}

export async function mutate(url,method,payload){
  const response=await fetch(url,{method,credentials:'same-origin',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content,Accept:'application/json','Content-Type':'application/json'},body:JSON.stringify(payload)});
  if(response.status===204)return null;
  const json=await response.json().catch(()=>null);
  if(!response.ok){
    const error=new Error(accessError(response.status) || json?.message || 'Сервер повернув статус '+response.status+'.');
    error.errors=response.status===422?json?.errors:undefined;
    throw error;
  }
  return json;
}
