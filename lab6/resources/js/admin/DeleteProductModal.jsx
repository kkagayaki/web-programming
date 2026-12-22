import Modal from './Modal';
export default function DeleteProductModal({item,error,onDelete,...modal}){
  return <Modal {...modal} title="Видалення автомобіля" footer={<>
    <button data-initial-focus disabled={modal.busy} onClick={modal.onClose}>Скасувати</button>
    <button className="action danger" disabled={modal.busy} onClick={onDelete}>{modal.busy?'Видалення…':'Видалити'}</button>
  </>}><p>Видалити «{item.title}»?</p>{error&&<p role="alert">{error}</p>}</Modal>;
}
