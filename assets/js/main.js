// small script: load chi tiết lô bằng AJAX
document.addEventListener('DOMContentLoaded', function(){
  document.querySelectorAll('.list-lo').forEach(function(el){
    el.addEventListener('click', function(){
      var ma = this.dataset.maLo || this.getAttribute('data-ma-lo');
      fetch('index.php?hanh_dong=xemChiTiet&ma_lo=' + encodeURIComponent(ma))
        .then(r => r.text())
        .then(html => {
          document.getElementById('khung-chitiet').innerHTML = html;
        });
    });
  });
});