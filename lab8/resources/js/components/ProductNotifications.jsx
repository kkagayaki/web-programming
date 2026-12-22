import {useEffect,useState} from 'react';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

export default function ProductNotifications() {
  const [items,setItems] = useState([]);
  const [open,setOpen] = useState(false);
  useEffect(() => {
    const key = import.meta.env.VITE_PUSHER_APP_KEY;
    const cluster = import.meta.env.VITE_PUSHER_APP_CLUSTER;
    if (!key || !cluster) return;
    const echo = new Echo({broadcaster:'pusher', client:new Pusher(key,{cluster,forceTLS:true})});
    const channel = echo.channel('products');
    channel.listen('.product.created', event => {
      if (!Number.isInteger(event?.id) || typeof event.title !== 'string' || typeof event.url !== 'string') return;
      let url;
      try { url = new URL(event.url, window.location.origin); } catch { return; }
      if (!/^https?:$/.test(url.protocol) || !/^\/catalog\/[^/]+$/.test(url.pathname)) return;
      if (url.origin !== window.location.origin &&
          !(['localhost','127.0.0.1'].includes(url.hostname) &&
            ['localhost','127.0.0.1'].includes(window.location.hostname) &&
            url.port === window.location.port && url.protocol === window.location.protocol)) return;
      const item = {id:event.id,title:event.title,path:url.pathname};
      setItems(previous => previous.some(entry => entry.id === item.id) ? previous : [item,...previous]);
    });
    return () => {
      channel.stopListening('.product.created');
      echo.leave('products');
      echo.disconnect();
    };
  },[]);

  return <div className="product-notifications">
    <button type="button" aria-expanded={open} aria-controls="product-notifications-list"
      onClick={() => setOpen(value => !value)}>Сповіщення <span aria-live="polite">{items.length}</span></button>
    <div id="product-notifications-list" className="product-notifications__panel" hidden={!open}>
      {!items.length ? <p>Нових сповіщень немає.</p> :
        <ul>{items.map(item => <li key={item.id}><a href={item.path}>{item.title}</a></li>)}</ul>}
    </div>
  </div>;
}
