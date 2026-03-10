<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>Nhập địa chỉ</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:           #F2F8F3;
            --white:        #FFFFFF;
            --dark:         #162418;
            --accent:       #2A7A3B;
            --accent-light: #E4F4E7;
            --accent-mid:   #C2E3C8;
            --muted:        #5C7A62;
            --border:       #D0E8D5;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

        .card {
            width: 100%;
            max-width: 480px;
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 8px 36px rgba(42,122,59,.1);
            overflow: hidden;
        }

        /* ── Card Header ── */
        .card-header {
            background: var(--accent);
            padding: 22px 28px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .back-btn {
            width: 34px; height: 34px;
            border-radius: 8px;
            border: 1.5px solid rgba(255,255,255,.35);
            background: transparent;
            color: var(--white);
            font-size: 17px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: background .2s;
            flex-shrink: 0;
        }
        .back-btn:hover { background: rgba(255,255,255,.15); }
        .card-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--white);
        }

        /* ── Card Body ── */
        .card-body {
            padding: 28px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .field { display: flex; flex-direction: column; gap: 6px; }

        label {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: var(--muted);
        }

        select {
            width: 100%;
            padding: 11px 38px 11px 14px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--dark);
            background: var(--white);
            outline: none;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%235C7A62' d='M6 8L0 0h12z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            transition: border-color .2s, box-shadow .2s;
            cursor: pointer;
        }
        select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(42,122,59,.1);
        }
        select:disabled {
            background-color: var(--bg);
            color: var(--muted);
            cursor: not-allowed;
        }

        /* ── Divider ── */
        .divider {
            height: 1px;
            background: var(--border);
            margin: 2px 0;
        }

        /* ── Submit Button ── */
        .submit-btn {
            width: 100%;
            padding: 13px;
            background: var(--accent);
            color: var(--white);
            border: none;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: all .25s;
            letter-spacing: .02em;
        }
        .submit-btn:hover {
            background: #1f5e2c;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(42,122,59,.3);
        }

        /* ── Card Footer ── */
        .card-footer {
            padding: 0 28px 28px;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <button class="back-btn" type="button" onclick="history.back()">&#8592;</button>
        <h2>📍 Nhập địa chỉ</h2>
    </div>

    <form method="POST" action="{{ route('user.add_address') }}">
        @csrf

        <div class="card-body">

            <!-- Tỉnh -->
            <div class="field">
                <label>Tỉnh / Thành phố</label>
                <select id="province" required>
                    <option value="">-- Chọn tỉnh --</option>
                </select>
                <input type="hidden" name="province" id="province_name">
            </div>

            <!-- Huyện -->
            <div class="field">
                <label>Quận / Huyện</label>
                <select id="district" required>
                    <option value="">-- Chọn huyện --</option>
                </select>
                <input type="hidden" name="district" id="district_name">
            </div>

            <!-- Xã -->
            <div class="field">
                <label>Phường / Xã</label>
                <select id="ward" required>
                    <option value="">-- Chọn xã --</option>
                </select>
                <input type="hidden" name="ward" id="ward_name">
            </div>

            <div class="divider"></div>
        </div>

        <div class="card-footer">
            <button type="submit" class="submit-btn">💾 Lưu địa chỉ</button>
        </div>

    </form>
</div>

<script>
const provinceSelect = document.getElementById('province');
const districtSelect = document.getElementById('district');
const wardSelect     = document.getElementById('ward');

const provinceName = document.getElementById('province_name');
const districtName = document.getElementById('district_name');
const wardName     = document.getElementById('ward_name');

// ================= LOAD TỈNH =================
fetch('https://provinces.open-api.vn/api/p/')
  .then(res => res.json())
  .then(data => {
    data.forEach(p => {
      const option = document.createElement('option');
      option.value = p.code;
      option.textContent = p.name;
      option.dataset.name = p.name;
      provinceSelect.appendChild(option);
    });
  });

// ================= LOAD HUYỆN =================
provinceSelect.addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    provinceName.value = selected.dataset.name || '';

    districtSelect.innerHTML = '<option value="">-- Chọn huyện --</option>';
    wardSelect.innerHTML     = '<option value="">-- Chọn xã --</option>';
    districtName.value = '';
    wardName.value     = '';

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