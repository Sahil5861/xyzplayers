@extends('layout.default')
@section('mytitle', 'Network Content')
@section('page', 'Channels / Content')

@section('content')
    <div class="layout-px-spacing">
        <div class="row layout-top-spacing">
            <div class="col-xl-12 col-lg-12 col-sm-12 layout-spacing">

                <div class="widget-content widget-content-area br-6">

                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
                        <h5 class="mb-0">
                            <img src="{{ $network->logo }}" alt="{{ $network->name ?? 'Network' }}" width="60" class="mx-4">  {{ $network->name ?? 'Network' }} — Content
                        </h5>

                        <div>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="refreshContentBtn">
                                <i class="bi bi-arrow-clockwise"></i> Refresh
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="exportSelectedBtn">
                                Export Selected (CSV)
                            </button>
                            <button type="button" class="btn btn-primary btn-sm" id="exportAllBtn">
                                Export All (CSV)
                            </button>
                        </div>
                    </div>

                    {{-- ================= FILTERS ================= --}}
                    <div class="row mb-3">
                        <div class="col-md-3 col-sm-6 mb-2">
                            <label for="filterType" class="mb-1">Type</label>
                            <select id="filterType" class="form-control">
                                <option value="">All Types</option>
                                @foreach ($content_types as $key => $label)
                                    <option value="{{ $key }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-2">
                            <label for="filterGenre" class="mb-1">Genre</label>
                            <select id="filterGenre" class="form-control">
                                <option value="">All Genres</option>
                                @foreach ($genres as $g)
                                    <option value="{{ $g }}">{{ $g }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3 col-sm-6 mb-2 d-flex align-items-end">
                            <button type="button" class="btn btn-secondary w-100" id="clearFiltersBtn">
                                Clear Filters
                            </button>
                        </div>
                    </div>

                    <div id="contentAlert"></div>

                    {{-- ================= TABLE ================= --}}
                    <div class="table-responsive mb-4" style="position: relative; min-height: 120px;">

                        {{-- Loading overlay --}}
                        <div id="contentLoader"
                            style="
                        display: none;
                        position: absolute;
                        top: 0; left: 0; right: 0; bottom: 0;
                        background: rgba(255,255,255,0.75);
                        z-index: 10;
                        align-items: center;
                        justify-content: center;
                        flex-direction: column;
                    ">
                            <div class="spinner-border text-primary" role="status" style="width:2.5rem;height:2.5rem;">
                                <span class="sr-only">Loading...</span>
                            </div>
                            <div class="mt-2 text-muted">Loading...</div>
                        </div>

                        <table class="table table-hover" id="contentTable">
                            <thead>
                                <tr>
                                    <th style="width:40px;">
                                        <input type="checkbox" id="selectAllCheckbox">
                                    </th>
                                    <th style="width:70px;">Image</th>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Genre</th>
                                    <th>Created Date</th>
                                    <th style="width:90px;">Action</th>
                                </tr>
                            </thead>
                            <tbody id="contentTableBody">
                            </tbody>
                        </table>
                    </div>

                    <div class="text-muted small">
                        <span id="rowCountLabel">0</span> record(s) &nbsp;|&nbsp;
                        <span id="selectedCountLabel">0</span> selected
                    </div>

                    {{-- ================= VIDEO PLAY MODAL ================= --}}
                    <div class="modal fade" id="playVideoModal" tabindex="-1" role="dialog"
                        aria-labelledby="playVideoModalLabel" aria-hidden="true">

                        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">

                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title text-black" id="playVideoModalLabel">Play</h5>

                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <div class="modal-body p-0" style="background:#000;">
                                    <video id="playVideoPlayer" class="w-100" style="max-height:80vh; display:block;"
                                        controls>
                                    </video>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer')
    <style>
        #contentLoader.show {
            display: flex !important;
        }
    </style>
    <script>
        $(document).ready(function() {

            var networkId = @json($network_id);
            var listUrl = "{{ route('getNetworkContentList', ':id') }}".replace(':id', networkId);

            // Full filtered dataset currently loaded (index-aligned with DataTable rows).
            var currentData = [];

            // Indices (into currentData) that are checked — kept across pagination/search/redraws.
            var selectedIndices = {};

            var placeholderImg = 'https://via.placeholder.com/60x80?text=No+Img';

            // Har type-key ke liye edit route (ye routes tum apne app ke actual naam se replace karo)
            var editRoutes = {
                "Movies": "{{ route('edit-movie', ':id') }}",
                "Web Series": "{{ route('admin.webseries.seasons', ':id') }}",
                "TV Shows": "{{ route('admin.tvshow.season', ':id') }}",
                "TV Shows Pak": "#:id",
                kidchannels: "#:id",
                religiouschannels: "#:id",
                sports: "#:id"
                // stageshowspak: "{{ route('edit-stageshow', ':id') }}",
                // laughtershows: "{{ route('edit-laughtershow', ':id')}}",
                // adultmovies: "#:id",
            };

            function getEditUrl(row) {
                
                var key = row.content_type_label || labelToKey[row.content_type_label];
                console.log(key);
                var pattern = editRoutes[key];
                if (!pattern) return '#';
                var encodedId = btoa(row.id); // <-- yahan base64 encode ho raha hai
                return pattern.replace(':id', encodedId);
            }

            function safe(val) {
                return (val === undefined || val === null) ? '' : val;
            }

            function getImageUrl(row) {
                return safe(row.image || row.poster || row.thumbnail || row.logo || row.cover || row.banner);
            }

            function getVideoUrl(row) {
                return safe(row.video_url || row.video || row.movie_url || row.stream_url || row.trailer_url || row
                    .url || row.file_url);
            }

            function isMovieRow(row) {
                return row.content_type_label === 'Movies';
            }

            function showLoader() {
                $('#contentLoader').addClass('show');
            }

            function hideLoader() {
                $('#contentLoader').removeClass('show');
            }

            var table = $('#contentTable').DataTable({
                data: [],
                deferRender: true,
                order: [
                    [5, 'desc']
                ],
                columns: [{
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            if (type !== 'display') return '';
                            var checked = selectedIndices[meta.row] ? 'checked' : '';
                            return '<input type="checkbox" class="rowCheckbox" data-index="' + meta
                                .row + '" ' + checked + '>';
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            if (type !== 'display') return '';
                            var title = safe(row.title || row.name);
                            var imageUrl = getImageUrl(row);
                            var src = imageUrl ? imageUrl : placeholderImg;
                            return '<img src="' + src + '" alt="' + title + '" ' +
                                'style="height:60px;object-fit:cover;border-radius:4px;" ' +
                                'onerror="this.onerror=null;this.src=\'' + placeholderImg + '\';">';
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            return safe(row.title || row.name);
                        }
                    },
                    {
                        data: 'content_type_label',
                        render: function(data) {
                            return safe(data);
                        }
                    },
                    {
                        data: null,
                        render: function(data, type, row) {
                            return safe(row.genre || row.genres);
                        }
                    },
                    {
                        data: 'created_at',
                        render: function(data) {
                            if (!data) return '-';
                    
                            const date = new Date(data);
                    
                            return date.toLocaleDateString('en-GB', {
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric'
                            });
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,

                        render: function(data, type, row, meta) {
                            if (type !== 'display') return '';

                            let html = '<div class="d-flex justify-content-start gap-2">';

                            var editUrl = getEditUrl(row);

                            // View button - sab rows, naya tab me apna respective edit page kholega
                            html +=
                                '<a href="' + editUrl + '" target="_blank" rel="noopener" ' +
                                'class="btn btn-sm btn-outline-secondary d-flex justify-content-start align-items-center">' +
                                '<i class="bi bi-eye mx-2"></i>View</a>';

                            // Play button - sirf movie rows
                            if (isMovieRow(row)) {
                                html += ' ' +
                                    '<a href="javascript:void(0)" class="btn btn-sm btn-outline-primary playBtn d-flex justify-content-start align-items-center" ' +
                                    'data-index="' + meta.row + '"> <i class="bi bi-play"></i> Play</a>';
                            }

                            html += '</div>';

                            return html;
                        }
                    },
                ],
                language: {
                    emptyTable: 'No content found.',
                    zeroRecords: 'No matching content found.'
                },
                drawCallback: function() {
                    updateSelectedCount();
                    $('#selectAllCheckbox').prop('checked', false);
                }
            });

            function loadContent(keepPage = false ) {
                var data_for = $('#filterType').val();
                var genre = $('#filterGenre').val();

                // Current DataTable state
                var currentPage = 0;
                var currentLength = table.page.len();

                if (keepPage) {
                    currentPage = table.page();
                }

                $('#contentAlert').html('');
                selectedIndices = {};

                $.ajax({
                    type: 'GET',
                    url: listUrl,
                    data: {
                        data_for: data_for,
                        genre: genre,
                        status: status,
                    },
                    beforeSend: function() {
                        showLoader();
                        table.clear().draw();
                        $('#rowCountLabel').text('...');
                    },
                    success: function(response) {
                        currentData = (response && response.data) ? response.data : [];
                        table.clear();
                        table.rows.add(currentData);
                        table.draw();
                        $('#rowCountLabel').text(currentData.length);

                        if (keepPage) {

                            var pageCount = table.page.info().pages;

                            // Agar previous page ab exist nahi karta
                            // to last available page par chale jayega
                            var targetPage = Math.min(currentPage, Math.max(0, pageCount - 1));

                            table.page.len(currentLength);
                            table.page(targetPage).draw(false);
                        }
                    },
                    error: function() {
                        currentData = [];
                        table.clear().draw();
                        $('#rowCountLabel').text(0);
                        $('#contentAlert').html(
                            '<div class="alert alert-danger">Failed to load content.</div>');
                    },
                    complete: function() {
                        hideLoader();
                    }
                });
            }

            // ---- Select-all / row-checkbox handling ----
            // Select-all applies to the FULL filtered dataset (all pages), not just the visible page.
            $(document).on('change', '#selectAllCheckbox', function() {
                var checked = $(this).is(':checked');
                selectedIndices = {};
                if (checked) {
                    currentData.forEach(function(row, i) {
                        selectedIndices[i] = true;
                    });
                }
                table.rows().invalidate().draw(false);
                updateSelectedCount();
            });

            $(document).on('change', '.rowCheckbox', function() {
                var index = $(this).data('index');
                if ($(this).is(':checked')) {
                    selectedIndices[index] = true;
                } else {
                    delete selectedIndices[index];
                }
                updateSelectedCount();
            });

            function updateSelectedCount() {
                $('#selectedCountLabel').text(Object.keys(selectedIndices).length);
            }

            // ---- Play video (movies only) ----
            $(document).on('click', '.playBtn', function(e) {
                e.preventDefault();

                var index = $(this).data('index');
                var row = currentData[index];

                if (!row) {
                    console.error('Play button: could not find row for index', index);
                    return;
                }

                var videoUrl = getVideoUrl(row);
                var title = row.title || row.name || 'Play';

                if (!videoUrl) {
                    $('#contentAlert').html(
                        '<div class="alert alert-warning">No video URL found for this title.</div>');
                    return;
                }

                $('#playVideoModalLabel').text(title);

                var player = document.getElementById('playVideoPlayer');
                player.src = videoUrl;

                var $modal = $('#playVideoModal');

                // Re-parent the modal to <body>. If it stays nested inside a
                // dashboard widget/card whose ancestor has CSS transform/overflow
                // set (common in admin themes for sidebar animations), a
                // Bootstrap modal (position:fixed) can end up invisible or
                // clipped even though .modal('show') "succeeds". Moving it to
                // <body> avoids that entirely.
                if (!$modal.parent().is('body')) {
                    $modal.appendTo('body');
                }

                if (typeof $modal.modal === 'function') {
                    // Bootstrap 4 (jQuery plugin)
                    $modal.modal('show');
                } else if (window.bootstrap && window.bootstrap.Modal) {
                    // Bootstrap 5 (no jQuery plugin — use the JS API directly)
                    var bsModal = window.bootstrap.Modal.getOrCreateInstance(document.getElementById(
                        'playVideoModal'));
                    bsModal.show();
                } else {
                    console.error('Bootstrap modal JS not found on this page.');
                    $('#contentAlert').html(
                        '<div class="alert alert-danger">Could not open the video player (Bootstrap modal script missing).</div>'
                    );
                    return;
                }

                $modal.off('shown.bs.modal.playVideo').on('shown.bs.modal.playVideo', function() {
                    player.play().catch(function() {
                        // Autoplay may be blocked by the browser — user can hit play manually.
                    });
                });
            });

            // Stop playback and free the video source when the modal is closed.
            $(document).on('hidden.bs.modal', '#playVideoModal', function() {
                var player = document.getElementById('playVideoPlayer');
                player.pause();
                player.removeAttribute('src');
                player.load();
            });

            // ---- Filters ----
            $('#filterType, #filterGenre').on('change', loadContent);

            $('#clearFiltersBtn').on('click', function() {
                $('#filterType').val('');
                $('#filterGenre').val('').trigger('refresh');
                loadContent();
            });

            $('#refreshContentBtn').on('click', function() {
                loadContent(true);
            });

            // ---- CSV export helpers ----
            function toCsv(rows) {
                var headers = ['Title', 'Type', 'Genre', 'Created Date', 'Image URL'];
                var lines = [headers.join(',')];

                rows.forEach(function(row) {
                    var title = safe(row.title || row.name);
                    var type = safe(row.content_type_label);
                    var genre = safe(row.genre || row.genres);
                    var date = safe(row.created_at);
                    var image = getImageUrl(row);

                    var cells = [title, type, genre, date, image].map(function(val) {
                        val = String(val).replace(/"/g, '""');
                        return '"' + val + '"';
                    });

                    lines.push(cells.join(','));
                });

                return lines.join('\n');
            }

            function downloadCsv(csvContent, filename) {
                var blob = new Blob([csvContent], {
                    type: 'text/csv;charset=utf-8;'
                });
                var link = document.createElement('a');
                var url = URL.createObjectURL(blob);

                link.setAttribute('href', url);
                link.setAttribute('download', filename);
                link.style.visibility = 'hidden';

                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }

            $('#exportAllBtn').on('click', function() {
                if (!currentData.length) {
                    $('#contentAlert').html('<div class="alert alert-warning">No data to export.</div>');
                    return;
                }
                downloadCsv(toCsv(currentData), 'network-content-all.csv');
            });

            $('#exportSelectedBtn').on('click', function() {
                var indexes = Object.keys(selectedIndices);

                if (!indexes.length) {
                    $('#contentAlert').html(
                        '<div class="alert alert-warning">Please select at least one row to export.</div>'
                    );
                    return;
                }

                var selectedRows = indexes.map(function(i) {
                    return currentData[i];
                });

                downloadCsv(toCsv(selectedRows), 'network-content-selected.csv');
            });

            // Initial load
            loadContent();
        });
    </script>
@endsection
