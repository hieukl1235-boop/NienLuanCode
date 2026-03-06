<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Nhập địa chỉ</title>
</head>
<body>

<form method="POST" action="{{ route('user.add_address') }}">
    @csrf

    <!-- TỈNH -->
    <label>Tỉnh / Thành phố</label><br>
    <select id="province" required>
        <option value="">-- Chọn tỉnh --</option>
    </select>
    <input type="hidden" name="province" id="province_name">
    <br><br>

    <!-- HUYỆN -->
    <label>Quận / Huyện</label><br>
    <select id="district" required>
        <option value="">-- Chọn huyện --</option>
    </select>
    <input type="hidden" name="district" id="district_name">
    <br><br>

    <!-- XÃ -->
    <label>Phường / Xã</label><br>
    <select id="ward" required>
        <option value="">-- Chọn xã --</option>
    </select>
    <input type="hidden" name="ward" id="ward_name">
    <br><br>

    <button type="submit">Lưu địa chỉ</button>
</form>

<script>
const provinceSelect = document.getElementById('province');
const districtSelect = document.getElementById('district');
const wardSelect = document.getElementById('ward');

const provinceName = document.getElementById('province_name');
const districtName = document.getElementById('district_name');
const wardName = document.getElementById('ward_name');


// ================= LOAD TỈNH =================
fetch('https://provinces.open-api.vn/api/p/')
  .then(res => res.json())
  .then(data => {
    data.forEach(p => {
      const option = document.createElement('option');
      option.value = p.code;          // dùng code cho API
      option.textContent = p.name;    // hiển thị tên
      option.dataset.name = p.name;   // lưu tên
      provinceSelect.appendChild(option);
    });
  });


// ================= LOAD HUYỆN =================
provinceSelect.addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    provinceName.value = selected.dataset.name || '';

    districtSelect.innerHTML = '<option value="">-- Chọn huyện --</option>';
    wardSelect.innerHTML = '<option value="">-- Chọn xã --</option>';

    districtName.value = '';
    wardName.value = '';

    if (!this.value) return;

    fetch(`https://provinces.open-api.vn/api/p/${this.value}?depth=2`)
      .then(res => res.json())
      .then(data => {
        data.districts.forEach(d => {
          const option = document.createElement('option');
          option.value = d.code;
          option.textContent = d.name;
          option.dataset.name = d.name;
          districtSelect.appendChild(option);
        });
      });
});


// ================= LOAD XÃ =================
districtSelect.addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    districtName.value = selected.dataset.name || '';

    wardSelect.innerHTML = '<option value="">-- Chọn xã --</option>';
    wardName.value = '';

    if (!this.value) return;

    fetch(`https://provinces.open-api.vn/api/d/${this.value}?depth=2`)
      .then(res => res.json())
      .then(data => {
        data.wards.forEach(w => {
          const option = document.createElement('option');
          option.value = w.code;
          option.textContent = w.name;
          option.dataset.name = w.name;
          wardSelect.appendChild(option);
        });
      });
});


// ================= LƯU TÊN XÃ =================
wardSelect.addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    wardName.value = selected.dataset.name || '';
});
</script>

</body>
</html>