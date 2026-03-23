<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$currentPage = 'songs';
$settings    = getAllSettings($pdo);
$pageTitle   = 'Şarkılar';
$pageDesc    = '1881 Music tüm şarkıları - dinle, keşfet';

// Filtreler
$filterArtist = (int)($_GET['artist'] ?? 0);
$searchQuery  = trim($_GET['q'] ?? '');

// Tüm sanatçılar (filtre için)
$allArtists = $pdo->query("
    SELECT DISTINCT a.id, a.name, a.slug
    FROM artists a
    INNER JOIN songs s ON s.artist_id = a.id
    WHERE a.is_active = 1 AND s.is_active = 1
    ORDER BY a.sort_order ASC, a.name ASC
")->fetchAll();

// Şarkılar sorgusu
$params = [];
$where  = ['s.is_active = 1', 'a.is_active = 1'];

if ($filterArtist) {
    $where[]  = 's.artist_id = ?';
    $params[] = $filterArtist;
}
if ($searchQuery) {
    $where[]  = '(s.title LIKE ? OR a.name LIKE ?)';
    $params[] = '%' . $searchQuery . '%';
    $params[] = '%' . $searchQuery . '%';
}

$whereSQL = implode(' AND ', $where);

$songs = $pdo->prepare("
    SELECT s.*, a.name AS artist_name, a.slug AS artist_slug, a.photo AS artist_photo
    FROM songs s
    JOIN artists a ON s.artist_id = a.id
    WHERE $whereSQL
    ORDER BY a.sort_order ASC, s.sort_order ASC, s.release_date DESC
");
$songs->execute($params);
$songs = $songs->fetchAll();

// Seçili sanatçı adı (başlık için)
$selectedArtistName = '';
if ($filterArtist) {
    foreach ($allArtists as $a) {
        if ($a['id'] == $filterArtist) { $selectedArtistName = $a['name']; break; }
    }
}

include 'includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <div class="breadcrumb">
      <a href="index.php">Anasayfa</a>
      <span><i class="fas fa-chevron-right" style="font-size:.6rem"></i></span>
      <span>Şarkılar</span>
      <?php if ($selectedArtistName): ?>
      <span><i class="fas fa-chevron-right" style="font-size:.6rem"></i></span>
      <span><?= e($selectedArtistName) ?></span>
      <?php endif; ?>
    </div>
    <h1><?= $selectedArtistName ? e($selectedArtistName) . ' — Şarkılar' : 'Tüm Şarkılar' ?></h1>
    <p><?= count($songs) ?> şarkı • 1881 Music</p>
  </div>
</section>

<section class="section-darker">
  <div class="container">

    <!-- Filtre & Arama Barı -->
    <div class="songs-filter-bar" id="songsFilterBar">

      <!-- Arama -->
      <div class="songs-search">
        <i class="fas fa-search"></i>
        <input type="text" id="songSearchInput" placeholder="Şarkı veya sanatçı ara..."
               value="<?= e($searchQuery) ?>" autocomplete="off">
        <?php if ($searchQuery): ?>
        <a href="sarkilar.php<?= $filterArtist ? '?artist='.$filterArtist : '' ?>" class="search-clear"><i class="fas fa-times"></i></a>
        <?php endif; ?>
      </div>

      <!-- Sanatçı Filtreleri -->
      <div class="songs-artist-filters">
        <a href="sarkilar.php<?= $searchQuery ? '?q='.urlencode($searchQuery) : '' ?>"
           class="artist-filter-btn <?= !$filterArtist ? 'active' : '' ?>">
          <i class="fas fa-music"></i> Tümü
        </a>
        <?php foreach ($allArtists as $artist): ?>
        <a href="sarkilar.php?artist=<?= $artist['id'] ?><?= $searchQuery ? '&q='.urlencode($searchQuery) : '' ?>"
           class="artist-filter-btn <?= $filterArtist == $artist['id'] ? 'active' : '' ?>">
          <img src="<?= artistPhotoUrl($artist['photo'] ?? null, $artist['name']) ?>"
               alt="" class="artist-filter-avatar"
               onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($artist['name']) ?>&size=60&background=c9a84c&color=0d0d0d'">
          <?= e($artist['name']) ?>
        </a>
        <?php endforeach; ?>
      </div>

      <!-- Görünüm Toggler -->
      <div class="view-toggle">
        <button class="view-btn active" id="viewList" title="Liste görünümü"><i class="fas fa-list"></i></button>
        <button class="view-btn" id="viewGrid" title="Grid görünümü"><i class="fas fa-grip"></i></button>
      </div>
    </div>

    <!-- Sonuç sayısı -->
    <div class="songs-result-info" id="songsResultInfo">
      <span id="visibleCount"><?= count($songs) ?></span> şarkı gösteriliyor
    </div>

    <?php if (empty($songs)): ?>
    <div class="empty-state">
      <i class="fas fa-music"></i>
      <h3>Şarkı bulunamadı</h3>
      <p>Farklı bir filtre veya arama terimi deneyin</p>
      <a href="sarkilar.php" class="btn btn-outline" style="margin-top:16px">Filtreyi Temizle</a>
    </div>

    <?php else: ?>

    <!-- LİSTE GÖRÜNÜMÜ -->
    <div class="songs-list-view" id="songsListView">
      <?php
      $currentArtistId = null;
      $rowNum = 0;
      foreach ($songs as $song):
        $videoId = getYouTubeVideoId($song['youtube_url']);
        $thumb   = $song['cover_image']
          ? SITE_URL . '/' . $song['cover_image']
          : ($videoId ? getYouTubeThumbnail($videoId) : '');
        $rowNum++;

        // Sanatçı grubu başlığı (filtre yoksa)
        if (!$filterArtist && $song['artist_id'] !== $currentArtistId):
          $currentArtistId = $song['artist_id'];
      ?>
      <div class="songs-group-header">
        <a href="sanatci-detay.php?slug=<?= e($song['artist_slug']) ?>" class="songs-group-artist">
          <img src="<?= artistPhotoUrl($song['artist_photo'] ?? null, $song['artist_name']) ?>"
               alt="<?= e($song['artist_name']) ?>" class="songs-group-avatar"
               onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($song['artist_name']) ?>&size=80&background=c9a84c&color=0d0d0d'">
          <span><?= e($song['artist_name']) ?></span>
          <i class="fas fa-chevron-right" style="font-size:.7rem;color:var(--color-text-dim)"></i>
        </a>
      </div>
      <?php
        $rowNum = 1;
        endif;
      ?>
      <div class="song-row" data-song-title="<?= e(mb_strtolower($song['title'])) ?>" data-artist="<?= e(mb_strtolower($song['artist_name'])) ?>"
           data-video-id="<?= e($videoId ?? '') ?>"
           data-title="<?= e($song['title']) ?> — <?= e($song['artist_name']) ?>">
        <div class="song-row-num"><?= $rowNum ?></div>

        <div class="song-row-thumb-wrap">
          <?php if ($thumb): ?>
          <img src="<?= e($thumb) ?>" alt="<?= e($song['title']) ?>" class="song-row-thumb"
               onerror="this.parentElement.classList.add('no-thumb')">
          <?php else: ?>
          <div class="song-row-thumb-placeholder"><i class="fas fa-music"></i></div>
          <?php endif; ?>
          <div class="song-row-play-overlay"><i class="fas fa-play"></i></div>
        </div>

        <div class="song-row-info">
          <div class="song-row-title"><?= e($song['title']) ?></div>
          <?php if (!$filterArtist): ?>
          <a href="sanatci-detay.php?slug=<?= e($song['artist_slug']) ?>" class="song-row-artist" onclick="event.stopPropagation()">
            <?= e($song['artist_name']) ?>
          </a>
          <?php endif; ?>
        </div>

        <?php if ($song['release_date']): ?>
        <div class="song-row-date"><?= e(formatDate($song['release_date'])) ?></div>
        <?php else: ?>
        <div class="song-row-date"></div>
        <?php endif; ?>

        <div class="song-row-actions">
          <?php if ($song['spotify_url']): ?>
          <a href="<?= e($song['spotify_url']) ?>" target="_blank" rel="noopener"
             class="song-action-btn spotify" title="Spotify'da Dinle" onclick="event.stopPropagation()">
            <i class="fab fa-spotify"></i>
          </a>
          <?php endif; ?>
          <button class="song-action-btn play"
                  data-play-video="<?= e($videoId ?? '') ?>"
                  data-play-title="<?= e($song['title']) ?> — <?= e($song['artist_name']) ?>"
                  title="YouTube'da Oynat" onclick="event.stopPropagation()">
            <i class="fas fa-play"></i>
          </button>
          <a href="sanatci-detay.php?slug=<?= e($song['artist_slug']) ?>"
             class="song-action-btn profile" title="Sanatçı Profili" onclick="event.stopPropagation()">
            <i class="fas fa-user"></i>
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- GRID GÖRÜNÜMÜ -->
    <div class="songs-grid-view" id="songsGridView" style="display:none">
      <div class="songs-grid">
        <?php foreach ($songs as $song):
          $videoId = getYouTubeVideoId($song['youtube_url']);
          $thumb   = $song['cover_image']
            ? SITE_URL . '/' . $song['cover_image']
            : ($videoId ? getYouTubeThumbnail($videoId) : '');
        ?>
        <div class="song-card"
             data-video-id="<?= e($videoId ?? '') ?>"
             data-title="<?= e($song['title']) ?> — <?= e($song['artist_name']) ?>"
             data-song-title="<?= e(mb_strtolower($song['title'])) ?>"
             data-artist="<?= e(mb_strtolower($song['artist_name'])) ?>">
          <div class="song-thumb-wrap">
            <?php if ($thumb): ?>
            <img src="<?= e($thumb) ?>" alt="<?= e($song['title']) ?>" class="song-thumb" loading="lazy"
                 onerror="this.parentElement.style.background='#1a1a1a'">
            <?php endif; ?>
            <div class="song-play-btn"><i class="fas fa-play"></i></div>
          </div>
          <div class="song-card-body">
            <div class="song-title"><?= e($song['title']) ?></div>
            <div class="song-artist-name"><?= e($song['artist_name']) ?></div>
            <div class="song-meta">
              <?php if ($song['release_date']): ?>
              <span class="song-date"><?= e(formatDate($song['release_date'])) ?></span>
              <?php else: ?><span></span><?php endif; ?>
              <?php if ($song['spotify_url']): ?>
              <a href="<?= e($song['spotify_url']) ?>" target="_blank" rel="noopener"
                 class="song-spotify-link" onclick="event.stopPropagation()" title="Spotify">
                <i class="fab fa-spotify"></i>
              </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Bulunamadı (JS arama için) -->
    <div class="empty-state" id="noResults" style="display:none">
      <i class="fas fa-search"></i>
      <h3>Sonuç bulunamadı</h3>
      <p>Farklı bir arama terimi deneyin</p>
    </div>

    <?php endif; ?>
  </div>
</section>

<style>
/* ---- Songs Page Specific Styles ---- */
.songs-filter-bar {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 16px;
  margin-bottom: 24px;
  padding: 16px 20px;
  background: var(--color-card);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
}
.songs-search {
  position: relative;
  flex: 1;
  min-width: 200px;
}
.songs-search i {
  position: absolute;
  left: 14px; top: 50%;
  transform: translateY(-50%);
  color: var(--color-text-dim);
  font-size: .85rem;
}
.songs-search input {
  width: 100%;
  background: var(--color-bg);
  border: 1px solid var(--color-border);
  color: var(--color-text);
  padding: 10px 36px;
  border-radius: 40px;
  font-size: .9rem;
  outline: none;
  transition: border-color .2s;
}
.songs-search input:focus { border-color: var(--color-gold); }
.songs-search input::placeholder { color: var(--color-text-dim); }
.search-clear {
  position: absolute;
  right: 12px; top: 50%;
  transform: translateY(-50%);
  color: var(--color-text-dim);
  font-size: .8rem;
  transition: color .2s;
}
.search-clear:hover { color: var(--color-gold); }

.songs-artist-filters {
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}
.artist-filter-btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 7px 14px;
  border-radius: 40px;
  font-size: .82rem;
  font-weight: 600;
  color: var(--color-text-muted);
  border: 1px solid var(--color-border);
  background: transparent;
  transition: all .2s;
  white-space: nowrap;
}
.artist-filter-btn:hover {
  color: var(--color-text);
  border-color: var(--color-gold);
}
.artist-filter-btn.active {
  background: rgba(201,168,76,.12);
  border-color: var(--color-gold);
  color: var(--color-gold);
}
.artist-filter-avatar {
  width: 22px; height: 22px;
  border-radius: 50%;
  object-fit: cover;
}
.view-toggle {
  display: flex;
  gap: 4px;
  margin-left: auto;
}
.view-btn {
  width: 36px; height: 36px;
  background: transparent;
  border: 1px solid var(--color-border);
  color: var(--color-text-muted);
  border-radius: var(--radius);
  cursor: pointer;
  font-size: .9rem;
  transition: all .2s;
  display: flex;
  align-items: center;
  justify-content: center;
}
.view-btn:hover, .view-btn.active {
  background: rgba(201,168,76,.1);
  border-color: var(--color-gold);
  color: var(--color-gold);
}

.songs-result-info {
  font-size: .82rem;
  color: var(--color-text-dim);
  margin-bottom: 16px;
  padding: 0 4px;
}

/* ---- Song Row (List View) ---- */
.songs-list-view { display: flex; flex-direction: column; }

.songs-group-header {
  margin-top: 32px;
  margin-bottom: 8px;
  padding-bottom: 12px;
  border-bottom: 1px solid var(--color-border);
}
.songs-group-header:first-child { margin-top: 0; }
.songs-group-artist {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  color: var(--color-text);
  font-size: 1rem;
  font-weight: 700;
  transition: color .2s;
}
.songs-group-artist:hover { color: var(--color-gold); }
.songs-group-avatar {
  width: 36px; height: 36px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid var(--color-border);
}

.song-row {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 10px 12px;
  border-radius: var(--radius);
  cursor: pointer;
  transition: background .2s;
  border: 1px solid transparent;
}
.song-row:hover {
  background: rgba(201,168,76,.04);
  border-color: rgba(201,168,76,.15);
}
.song-row-num {
  width: 28px;
  text-align: center;
  font-size: .82rem;
  color: var(--color-text-dim);
  flex-shrink: 0;
  font-weight: 600;
}
.song-row-thumb-wrap {
  position: relative;
  width: 52px; height: 52px;
  border-radius: 8px;
  overflow: hidden;
  background: #1a1a1a;
  flex-shrink: 0;
}
.song-row-thumb {
  width: 100%; height: 100%;
  object-fit: cover;
  display: block;
}
.song-row-thumb-placeholder {
  width: 100%; height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--color-text-dim);
  font-size: 1.1rem;
}
.song-row-play-overlay {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity .2s;
}
.song-row-play-overlay i {
  color: var(--color-gold);
  font-size: 1rem;
  padding-left: 2px;
}
.song-row:hover .song-row-play-overlay { opacity: 1; }

.song-row-info { flex: 1; min-width: 0; }
.song-row-title {
  font-size: .93rem;
  font-weight: 600;
  color: var(--color-text);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.song-row-artist {
  font-size: .78rem;
  color: var(--color-text-muted);
  margin-top: 2px;
  display: block;
  transition: color .2s;
}
.song-row-artist:hover { color: var(--color-gold); }

.song-row-date {
  font-size: .75rem;
  color: var(--color-text-dim);
  white-space: nowrap;
  flex-shrink: 0;
  min-width: 90px;
  text-align: right;
}

.song-row-actions {
  display: flex;
  gap: 6px;
  align-items: center;
  flex-shrink: 0;
  opacity: 0;
  transition: opacity .2s;
}
.song-row:hover .song-row-actions { opacity: 1; }

.song-action-btn {
  width: 32px; height: 32px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: .82rem;
  border: 1px solid var(--color-border);
  background: transparent;
  color: var(--color-text-muted);
  cursor: pointer;
  transition: all .2s;
}
.song-action-btn:hover { color: #fff; border-color: transparent; }
.song-action-btn.spotify:hover { background: #1db954; }
.song-action-btn.play { background: var(--color-gold); color: #000; border-color: transparent; padding-left: 2px; }
.song-action-btn.play:hover { background: var(--color-gold-light); }
.song-action-btn.profile:hover { background: rgba(201,168,76,.2); color: var(--color-gold); border-color: var(--color-gold); }

@media (max-width: 600px) {
  .songs-filter-bar { padding: 12px 14px; gap: 12px; }
  .songs-artist-filters { gap: 6px; }
  .artist-filter-btn { padding: 6px 10px; font-size: .76rem; }
  .song-row-date { display: none; }
  .song-row-actions { opacity: 1; }
  .view-toggle { display: none; }
  .songs-search { min-width: 100%; order: -1; }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {

  // ---- Canlı Arama ----
  const searchInput = document.getElementById('songSearchInput');
  const noResults   = document.getElementById('noResults');
  const countEl     = document.getElementById('visibleCount');

  function filterSongs(q) {
    q = q.toLowerCase().trim();
    const rows  = document.querySelectorAll('.song-row');
    const cards = document.querySelectorAll('#songsGridView .song-card');
    let visible = 0;

    rows.forEach(row => {
      const match = !q || row.dataset.songTitle.includes(q) || row.dataset.artist.includes(q);
      row.style.display = match ? '' : 'none';
      if (match) visible++;
    });
    cards.forEach(card => {
      const match = !q || card.dataset.songTitle.includes(q) || card.dataset.artist.includes(q);
      card.style.display = match ? '' : 'none';
    });

    if (countEl) countEl.textContent = visible;
    if (noResults) noResults.style.display = visible === 0 ? 'flex' : 'none';

    // Grup başlıklarını gizle (boş kalırsa)
    document.querySelectorAll('.songs-group-header').forEach(header => {
      let next = header.nextElementSibling;
      let hasVisible = false;
      while (next && !next.classList.contains('songs-group-header')) {
        if (next.classList.contains('song-row') && next.style.display !== 'none') {
          hasVisible = true; break;
        }
        next = next.nextElementSibling;
      }
      header.style.display = hasVisible ? '' : 'none';
    });
  }

  if (searchInput) {
    searchInput.addEventListener('input', () => filterSongs(searchInput.value));
  }

  // ---- Liste / Grid Toggle ----
  const viewList = document.getElementById('viewList');
  const viewGrid = document.getElementById('viewGrid');
  const listView = document.getElementById('songsListView');
  const gridView = document.getElementById('songsGridView');

  if (viewList && viewGrid) {
    viewList.addEventListener('click', () => {
      listView.style.display = '';
      gridView.style.display = 'none';
      viewList.classList.add('active');
      viewGrid.classList.remove('active');
      localStorage.setItem('songsView', 'list');
    });
    viewGrid.addEventListener('click', () => {
      listView.style.display = 'none';
      gridView.style.display = '';
      viewGrid.classList.add('active');
      viewList.classList.remove('active');
      localStorage.setItem('songsView', 'grid');
    });

    // Kayıtlı tercih
    if (localStorage.getItem('songsView') === 'grid') {
      viewGrid.click();
    }
  }

  // ---- Satıra tıklayınca YouTube aç ----
  document.querySelectorAll('.song-row[data-video-id]').forEach(row => {
    row.addEventListener('click', () => {
      if (row.dataset.videoId) {
        const modal = document.getElementById('ytModal');
        const frame = document.getElementById('ytFrame');
        const title = document.getElementById('ytModalTitle');
        if (modal && frame) {
          frame.src = `https://www.youtube.com/embed/${row.dataset.videoId}?autoplay=1&rel=0`;
          if (title) title.textContent = row.dataset.title || '';
          modal.classList.add('active');
          document.body.style.overflow = 'hidden';
        }
      }
    });
  });

});
</script>

<?php include 'includes/footer.php'; ?>
