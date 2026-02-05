// ===========================================
// PHẦN 1: KHAI BÁO BIẾN
// ===========================================

// Biến đếm số sản phẩm trong giỏ hàng
var soLuongGioHang = 0;


// ===========================================
// PHẦN 2: XỬ LÝ NÚT "THÊM VÀO GIỎ"
// ===========================================

// Lấy tất cả các nút "Thêm vào giỏ"
var cacNutThemGio = document.querySelectorAll('.btn-add-cart');

// Duyệt qua từng nút để gắn sự kiện click
for (var i = 0; i < cacNutThemGio.length; i++) {
    cacNutThemGio[i].onclick = function() {
        
        // Bước 1: Tăng số lượng trong giỏ
        soLuongGioHang = soLuongGioHang + 1;
        
        // Bước 2: Cập nhật số hiển thị trên icon giỏ hàng
        var soHienThi = document.querySelector('.cart .badge');
        soHienThi.textContent = soLuongGioHang;
        
        // Bước 3: Lấy tên sản phẩm
        var theSanPham = this.closest('.product-card');
        var tenSanPham = theSanPham.querySelector('h3').textContent;
        
        // Bước 4: Đổi màu nút thành xanh lá và đổi chữ
        this.textContent = 'Đã thêm!';
        this.style.backgroundColor = '#27ae60';
        
        // Bước 5: Lưu nút hiện tại vào biến
        var nutHienTai = this;
        
        // Bước 6: Sau 1 giây (1000 mili giây) đổi lại như cũ
        setTimeout(function() {
            nutHienTai.textContent = 'Thêm vào giỏ';
            nutHienTai.style.backgroundColor = '#3498db';
        }, 1000);
        
        // Bước 7: Hiển thị thông báo
        hienThiThongBao('Đã thêm "' + tenSanPham + '" vào giỏ hàng!');
    };
}


// ===========================================
// PHẦN 3: HÀM HIỂN THỊ THÔNG BÁO
// ===========================================

function hienThiThongBao(noiDung) {
    
    // Tạo khung thông báo
    var khungThongBao = document.createElement('div');
    khungThongBao.textContent = noiDung;
    
    // Trang trí cho khung thông báo
    khungThongBao.style.position = 'fixed';
    khungThongBao.style.top = '100px';
    khungThongBao.style.right = '20px';
    khungThongBao.style.backgroundColor = '#27ae60';
    khungThongBao.style.color = 'white';
    khungThongBao.style.padding = '15px 25px';
    khungThongBao.style.borderRadius = '5px';
    khungThongBao.style.boxShadow = '0 3px 10px rgba(0,0,0,0.3)';
    khungThongBao.style.zIndex = '10000';
    
    // Thêm khung thông báo vào trang web
    document.body.appendChild(khungThongBao);
    
    // Sau 3 giây (3000 mili giây) thì xóa thông báo
    setTimeout(function() {
        khungThongBao.remove();
    }, 3000);
}


// ===========================================
// PHẦN 4: XỬ LÝ CUỘN MƯỢT KHI CLICK MENU
// ===========================================

// Lấy tất cả link trong menu (home, sản phẩm, về chúng tôi...)
var cacLinkMenu = document.querySelectorAll('a[href^="#"]');

// Duyệt qua từng link
for (var i = 0; i < cacLinkMenu.length; i++) {
    cacLinkMenu[i].onclick = function(event) {
        
        // Ngăn không cho trang nhảy cục
        event.preventDefault();
        
        // Lấy phần cần cuộn tới (ví dụ: #products)
        var diaChi = this.getAttribute('href');
        var phanCanCuon = document.querySelector(diaChi);
        
        // Cuộn mượt mà tới phần đó
        if (phanCanCuon) {
            phanCanCuon.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    };
}


// ===========================================
// PHẦN 5: XỬ LÝ KHI CLICK VÀO GIỎ HÀNG
// ===========================================

var iconGioHang = document.querySelector('.cart');

iconGioHang.onclick = function(event) {
    event.preventDefault();
    
    // Kiểm tra xem giỏ có sản phẩm không
    if (soLuongGioHang > 0) {
        alert('Bạn có ' + soLuongGioHang + ' sản phẩm trong giỏ hàng!');
    } else {
        alert('Giỏ hàng của bạn đang trống!');
    }
};


// ===========================================
// PHẦN 6: XỬ LÝ KHI CLICK VÀO ICON TÌM KIẾM
// ===========================================

var iconTimKiem = document.querySelector('.nav-icons .icon:first-child');

iconTimKiem.onclick = function(event) {
    event.preventDefault();
    
    // Hiện hộp nhập liệu
    var tuKhoa = prompt('Nhập tên sản phẩm cần tìm:');
    
    // Nếu người dùng có nhập gì đó
    if (tuKhoa) {
        alert('Đang tìm kiếm: "' + tuKhoa + '"');
        // Sau này bạn có thể thêm code tìm kiếm thật ở đây
    }
};