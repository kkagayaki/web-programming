import Fields from './Fields';
export default function ProductForm(props){return <Fields {...props} fields={ [
  ['title','Назва'],['slug','Slug'],['category_id','Категорія','select'],['price','Ціна','number']
] }/>;}
