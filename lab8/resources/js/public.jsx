import {createRoot} from 'react-dom/client';
import ProductNotifications from './components/ProductNotifications';
const root = document.getElementById('product-notifications-root');
if (root) createRoot(root).render(<ProductNotifications/>);
