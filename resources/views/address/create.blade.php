<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nhập địa chỉ</title>
</head>
<body>

<form method="POST" action="/address">
    @csrf

    <label>Tỉnh / Thành phố</label><br>
    <select id="province" name="province" required>
        <option value="">-- Chọn tỉnh --</option>
    </select><br><br>

    <label>Quận / Huyện</label><br>
    <select id="district" name="district" required>
        <option value="">-- Chọn huyện --</option>
    </select><br><br>

    <label>Phường / Xã</label><br>
    <select id="ward" name="ward" required>
        <option value="">-- Chọn xã --</option>
    </select><br><br>

    <button type="submit">Lưu địa chỉ</button>
</form>

{{-- JS để gọi API --}}
<script>
const provinceSelect = document.getElementById('province');
const districtSelect = document.getElementById('district');
const wardSelect = document.getElementById('ward');

// Load tỉnh
fetch('https://provinces.open-api.vn/api/p/')
  .then(res => res.json())
  .then(data => {
    data.forEach(p => {
      provinceSelect.innerHTML +=
        `<option value="${p.code}">${p.name}</option>`;
    });
  });

// Khi chọn tỉnh → load huyện
provinceSelect.addEventListener('change', function () {
    let code = this.value;
    districtSelect.innerHTML = '<option value="">-- Chọn huyện --</option>';
    wardSelect.innerHTML = '<option value="">-- Chọn xã --</option>';

    if (!code) return;

    fetch(`https://provinces.open-api.vn/api/p/${code}?depth=2`)
      .then(res => res.json())
      .then(data => {
        data.districts.forEach(d => {
          districtSelect.innerHTML +=
            `<option value="${d.code}">${d.name}</option>`;
        });
      });
});

// Khi chọn huyện → load xã
districtSelect.addEventListener('change', function () {
    let code = this.value;
    wardSelect.innerHTML = '<option value="">-- Chọn xã --</option>';

    if (!code) return;

    fetch(`https://provinces.open-api.vn/api/d/${code}?depth=2`)
      .then(res => res.json())
      .then(data => {
        data.wards.forEach(w => {
          wardSelect.innerHTML +=
            `<option value="${w.code}">${w.name}</option>`;
        });
      });
});
</script>

</body>
</html>
