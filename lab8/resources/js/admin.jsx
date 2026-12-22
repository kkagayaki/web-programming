import {createRoot} from 'react-dom/client';
import Dashboard from './admin/Dashboard';
import ProductIndex from './admin/ProductIndex';
import CategoryIndex from './admin/CategoryIndex';
const screens={overview:Dashboard,products:ProductIndex,categories:CategoryIndex};
const container=document.getElementById('admin-content');
const Screen=screens[container.dataset.screen];
createRoot(container).render(<Screen/>);
