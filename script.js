function prefillEdit(data){
  document.getElementById('editModal').style.display='flex';
  document.getElementById('e_id').value=data.id;
  document.getElementById('e_name').value=data.name;
  document.getElementById('e_price').value=data.price;
  document.getElementById('e_qty').value=data.qty;
  document.getElementById('e_category').value=data.category;
  document.getElementById('e_low').value=data.low_stock_threshold||5;
}
function closeEdit(){ document.getElementById('editModal').style.display='none'; }
