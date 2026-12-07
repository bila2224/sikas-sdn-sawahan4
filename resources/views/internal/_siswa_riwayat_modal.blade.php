{{-- Modal Pop-up Riwayat Kelas Siswa (dipakai bersama di Daftar Siswa & Detail Siswa) --}}
<div id="modalRiwayatKelas"
     onclick="if (event.target === this) tutupModalRiwayatKelas()"
     style="display:none;position:fixed;inset:0;background:rgba(11,31,54,.55);backdrop-filter:blur(2px);z-index:999;align-items:center;justify-content:center;padding:20px">
  <div style="background:#fff;border-radius:14px;width:100%;max-width:540px;max-height:86vh;display:flex;flex-direction:column;box-shadow:0 20px 50px rgba(11,31,54,.25);overflow:hidden">
    {{-- Header --}}
    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:18px 20px;border-bottom:1px solid var(--border);background:#f8fbff">
      <div style="display:flex;align-items:center;gap:12px;min-width:0">
        <div style="width:42px;height:42px;border-radius:10px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:20px;color:var(--primary);flex-shrink:0"><iconify-icon icon="lucide:history"></iconify-icon></div>
        <div style="min-width:0">
          <div id="rkNama" style="font-weight:800;font-size:15px;color:var(--text-main);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">-</div>
          <div id="rkSub" style="font-size:11px;color:var(--text-muted);margin-top:2px">-</div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px">
            <span id="rkStatusBadge" class="pill" style="font-size:11px">-</span>
            <span id="rkKelasBadge" class="pill" style="background:#f1f5f9;color:var(--text-muted);font-size:11px">-</span>
          </div>
        </div>
      </div>
      <button type="button" onclick="tutupModalRiwayatKelas()" aria-label="Tutup"
              style="background:#fff;border:1px solid var(--border);border-radius:8px;width:32px;height:32px;display:flex;align-items:center;justify-content:center;cursor:pointer;color:var(--text-muted);font-size:16px;flex-shrink:0">
        <iconify-icon icon="lucide:x"></iconify-icon>
      </button>
    </div>

    {{-- Body Timeline --}}
    <div style="padding:20px 22px;overflow-y:auto;flex:1">
      <div id="rkTimeline" style="position:relative;padding-left:20px;border-left:2px solid var(--border)"></div>
    </div>

    {{-- Footer --}}
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:14px 20px;border-top:1px solid var(--border);background:#f8fafc">
      @if($showDetailLink ?? true)
        <a id="rkDetailLink" href="#"
           style="font-size:12px;font-weight:700;color:var(--primary);text-decoration:none;display:inline-flex;align-items:center;gap:4px">
          <iconify-icon icon="lucide:eye"></iconify-icon> Lihat Profil Lengkap
        </a>
      @else
        <span></span>
      @endif
      <button type="button" onclick="tutupModalRiwayatKelas()"
              style="background:#e2e8f0;color:var(--text-main);border:none;border-radius:8px;padding:8px 18px;font-size:12px;font-weight:700;cursor:pointer">
        Tutup
      </button>
    </div>
  </div>
</div>

<script>
  function bukaModalRiwayatKelas(data) {
    if (!data) return;

    const modal = document.getElementById('modalRiwayatKelas');
    document.getElementById('rkNama').textContent = data.nama_lengkap || '-';
    document.getElementById('rkSub').textContent =
      'NIS: ' + (data.nis || '-') + ' · NISN: ' + (data.nisn || '-') + ' · Wali: ' + (data.wali_murid || '-');

    const statusBadge = document.getElementById('rkStatusBadge');
    statusBadge.textContent = data.status_label || '-';
    statusBadge.style.background = data.status_bg || '#f1f1f1';
    statusBadge.style.color = data.status_color || '#6b7280';

    document.getElementById('rkKelasBadge').textContent = 'Kelas ' + (data.kelas_sekarang || '-');

    const detailLink = document.getElementById('rkDetailLink');
    if (detailLink) {
      detailLink.href = data.detail_url || '#';
    }

    const container = document.getElementById('rkTimeline');
    container.replaceChildren();

    const items = Array.isArray(data.timeline) ? data.timeline : [];
    if (items.length === 0) {
      container.style.borderLeft = 'none';
      container.style.paddingLeft = '0';
      const empty = document.createElement('div');
      empty.style.cssText = 'text-align:center;padding:24px 12px;color:var(--text-muted);font-size:13px;background:#f8fafc;border-radius:10px;border:1px dashed var(--border)';
      empty.textContent = 'Belum ada riwayat kelas tercatat untuk siswa ini.';
      container.appendChild(empty);
    } else {
      container.style.borderLeft = '2px solid var(--border)';
      container.style.paddingLeft = '20px';

      items.forEach(function (item, idx) {
        const row = document.createElement('div');
        row.style.cssText = 'position:relative;' + (idx < items.length - 1 ? 'margin-bottom:16px;' : '');

        const dot = document.createElement('span');
        dot.style.cssText = 'position:absolute;left:-26px;top:3px;width:10px;height:10px;border-radius:50%;border:2px solid #fff;box-shadow:0 0 0 1px rgba(0,0,0,.08)';
        dot.style.background = item.dot_color || '#0288d1';

        const periode = document.createElement('div');
        periode.style.cssText = 'font-size:11px;color:var(--text-muted);font-weight:600';
        periode.textContent = item.periode || '-';

        const kelas = document.createElement('div');
        kelas.style.cssText = 'font-weight:700;font-size:14px;color:var(--text-main);margin:2px 0';
        kelas.textContent = item.kelas || '-';

        const info = document.createElement('div');
        info.style.cssText = 'font-size:11px;color:var(--text-muted);display:flex;align-items:center;gap:6px;flex-wrap:wrap';

        const wali = document.createElement('span');
        wali.textContent = 'Wali Kelas: ' + (item.wali_kelas || '-');

        const badge = document.createElement('span');
        badge.className = 'pill';
        badge.style.cssText = 'font-size:10px;font-weight:700';
        badge.style.background = item.badge_bg || '#e8f8f0';
        badge.style.color = item.badge_color || '#1a7a4a';
        badge.textContent = item.badge || '-';

        info.appendChild(wali);
        info.appendChild(badge);

        row.appendChild(dot);
        row.appendChild(periode);
        row.appendChild(kelas);
        row.appendChild(info);

        if (item.meta) {
          const meta = document.createElement('div');
          meta.style.cssText = 'font-size:10px;color:#94a3b8;margin-top:3px';
          meta.textContent = item.meta;
          row.appendChild(meta);
        }

        container.appendChild(row);
      });
    }

    modal.style.display = 'flex';
  }

  function tutupModalRiwayatKelas() {
    const modal = document.getElementById('modalRiwayatKelas');
    if (modal) {
      modal.style.display = 'none';
    }
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      tutupModalRiwayatKelas();
    }
  });
</script>
