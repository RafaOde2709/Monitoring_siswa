<?php
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../config/helpers.php';
requireLogin();
$db = getDB();
$pageTitle = 'Timeline Kegiatan';
$pageSubtitle = 'Jadwal keseluruhan kegiatan';

$events = $db->query("SELECT * FROM timeline ORDER BY tanggal_mulai DESC")->fetchAll();

$extraCSS = [
    'https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css'
];
$extraJS = [
    'https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'
];

include __DIR__ . '/../../includes/header.php';
?>

<div class="toolbar">
    <div></div>
    <button class="btn btn-primary" onclick="document.getElementById('addModal').classList.add('active')"><i class="fas fa-plus"></i> Tambah Event</button>
</div>

<div class="card">
    <div id="calendar" style="min-height:600px"></div>
</div>

<!-- Add Event Modal -->
<div class="modal-overlay" id="addModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-calendar-plus"></i> Tambah Event</h3>
            <button class="modal-close" onclick="document.getElementById('addModal').classList.remove('active')">&times;</button>
        </div>
        <form method="POST" action="add_event.php">
            <div class="modal-body">
                <div class="form-group">
                    <label>Judul <span class="required">*</span></label>
                    <input type="text" name="judul" class="form-control" required placeholder="Judul kegiatan">
                </div>
                <div class="form-group">
                    <label>Jenis <span class="required">*</span></label>
                    <select name="jenis" class="form-control" required>
                        <option value="rabuan">Rabuan</option>
                        <option value="mentoring">Mentoring</option>
                        <option value="operasional">Operasional</option>
                        <option value="binjas">Bina Jasmani</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Tanggal Mulai <span class="required">*</span></label>
                        <input type="date" name="tanggal_mulai" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Selesai</label>
                        <input type="date" name="tanggal_selesai" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Deskripsi kegiatan"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="document.getElementById('addModal').classList.remove('active')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Event Detail Modal -->
<div class="modal-overlay" id="detailModal">
    <div class="modal">
        <div class="modal-header">
            <h3 id="detailTitle"></h3>
            <button class="modal-close" onclick="document.getElementById('detailModal').classList.remove('active')">&times;</button>
        </div>
        <div class="modal-body">
            <p><strong>Jenis:</strong> <span id="detailJenis" class="badge"></span></p>
            <p><strong>Tanggal:</strong> <span id="detailDate"></span></p>
            <p><strong>Deskripsi:</strong></p>
            <p id="detailDesc" style="color:var(--text-muted)"></p>
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline" onclick="document.getElementById('detailModal').classList.remove('active')">Tutup</button>
            <button class="btn btn-danger btn-sm" id="deleteEventBtn" onclick="deleteEvent()"><i class="fas fa-trash"></i> Hapus</button>
        </div>
    </div>
</div>

<?php
$colorMap = [
    'rabuan' => '#f59e0b',
    'mentoring' => '#8b5cf6',
    'operasional' => '#ef4444',
    'binjas' => '#06b6d4',
    'lainnya' => '#3b82f6'
];

$calendarEvents = [];
foreach ($events as $e) {
    $calendarEvents[] = [
        'id' => $e['id'],
        'title' => $e['judul'],
        'start' => $e['tanggal_mulai'],
        'end' => $e['tanggal_selesai'] ? date('Y-m-d', strtotime($e['tanggal_selesai'] . ' +1 day')) : null,
        'backgroundColor' => $colorMap[$e['jenis']] ?? '#3b82f6',
        'borderColor' => 'transparent',
        'extendedProps' => [
            'jenis' => $e['jenis'],
            'deskripsi' => $e['deskripsi'] ?? ''
        ]
    ];
}

$inlineJS = "
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'id',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listWeek'
        },
        height: 'auto',
        events: " . json_encode($calendarEvents) . ",
        eventClick: function(info) {
            document.getElementById('detailTitle').textContent = info.event.title;
            document.getElementById('detailJenis').textContent = info.event.extendedProps.jenis;
            document.getElementById('detailDate').textContent = info.event.start.toLocaleDateString('id-ID');
            document.getElementById('detailDesc').textContent = info.event.extendedProps.deskripsi || 'Tidak ada deskripsi';
            document.getElementById('deleteEventBtn').setAttribute('data-id', info.event.id);
            document.getElementById('detailModal').classList.add('active');
        }
    });
    calendar.render();
});

function deleteEvent() {
    var id = document.getElementById('deleteEventBtn').getAttribute('data-id');
    if (confirm('Hapus event ini?')) {
        window.location.href = 'delete_event.php?id=' + id;
    }
}
";
include __DIR__ . '/../../includes/footer.php';
?>
