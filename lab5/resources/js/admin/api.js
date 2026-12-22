import {useEffect,useState} from 'react';
export async function requestJson(url, signal) {
  const response = await fetch(url, {signal, headers:{Accept:'application/json'}});
  if (!response.ok) throw new Error(`Сервер повернув статус ${response.status}.`);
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
