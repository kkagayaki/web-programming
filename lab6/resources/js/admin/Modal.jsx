import {useLayoutEffect,useRef,useId} from 'react';
import {createPortal} from 'react-dom';
export default function Modal({title,onClose,busy,footer,children,fallback}) {
  const dialog=useRef(null);
  const id=useId();
  useLayoutEffect(()=>{
    const element=dialog.current;
    const trigger=document.activeElement;
    element.showModal();
    element.querySelector('[data-initial-focus]')?.focus();
    return ()=>{
      element.close();
      (trigger?.isConnected ? trigger : fallback.current)?.focus();
    };
  },[fallback]);
  return createPortal(<dialog ref={dialog} aria-labelledby={id} onCancel={event=>{event.preventDefault();if(!busy)onClose();}}>
    <div className="modal-frame">
      <header><h2 id={id}>{title}</h2><button disabled={busy} onClick={onClose} aria-label="Закрити">×</button></header>
      <div className="modal-body">{children}</div>
      <footer>{footer}</footer>
    </div>
  </dialog>,document.getElementById('modal-root'));
}
