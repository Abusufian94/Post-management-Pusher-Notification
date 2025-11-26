@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h1>Dashboard of {{ Auth::user()->name }}!</h1>

    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-primary text-white shadow-sm border-0 rounded-3 p-3">
                <h1 class="mb-1">Total Posts</h1>
                <h2 id="total-posts">{{ $total ?? 0 }}</h2>
            </div>
        </div>
        <br>
        
    </div>

    <!-- Controls -->
    <div class="d-flex mb-3 gap-4">
        <button class="btn btn-sm btn-primary" id="btn-add-post">Add Post</button>
        <input id="search-input" class="form-control w-60" placeholder="Search posts..." />
    </div>

    <!-- Table -->
    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0" id="posts-table">
                <thead class="table-light">
                    <tr>
                        <th>SL/NO.</th>
                        <th>Title</th>
                        <th>Content</th>
                        <th>Created</th>
                        <th style="width:160px">Actions</th>
                    </tr>
                </thead>
                <tbody id="posts-tbody">
                    {{-- JS fills rows --}}
                </tbody>
            </table>
        </div>
        <div class="card-footer" id="posts-pagination"></div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="postModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="post-form" novalidate>
        <div class="modal-header">
          <h5 class="modal-title" id="postModalLabel">Add Post</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="post-id">
           
            <div class="mb-3">
                <label for="post-title" class="form-label">Title</label>
                <input type="text" id="post-title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="post-content" class="form-label">Content</label>
                <textarea id="post-content" class="form-control" rows="6"></textarea>
            </div>
            <div id="post-errors" class="text-danger"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" id="post-save-btn">Save</button>
        </div>
      </form>
    </div>
  </div>
</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"
      ></script>
<script>
$(function () {
    const ROUTES = {
        index: "{{ route('posts.index') }}",
        store: "{{ route('posts.store') }}",
        show: (id) => `/posts/${id}`,
        update: (id) => `/posts/${id}`,
        destroy: (id) => `/posts/${id}`
    };

    const $postsTbody = $('#posts-tbody');
    const $searchInput = $('#search-input');
    const $paginationDiv = $('#posts-pagination');
    const $btnAddPost = $('#btn-add-post');

    const postModalEl = document.getElementById('postModal');
    const bsPostModal = new bootstrap.Modal(postModalEl);
    const $postForm = $('#post-form');
    const $postIdInput = $('#post-id');
    const $titleInput = $('#post-title');
    const $contentInput = $('#post-content');
    const $errorsDiv = $('#post-errors');

    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    // Setup global CSRF header for AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    });

    let currentSearch = '';
    let perPage = 10;
    let currentPageUrl = ROUTES.index;
    let debounceTimer = null;

    function escapeHtml(s) {
        if (!s) return '';
        return s.replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
    }

    function truncate(s, n) {
        if (!s) return '';
        return s.length > n ? s.slice(0, n) + '…' : s;
    }

    function renderRows(data) {
        $postsTbody.empty();

        if (!data.data || data.data.length === 0) {
            $postsTbody.html("<tr><td colspan='4' class='text-center py-3'>No posts</td></tr>");
            return;
        }

        let rows = '';
        $.each(data.data, function (i, post) {
            rows += `
                <tr>
                         <td>${i + 1}</td>

                    <td>${escapeHtml(post.title)}</td>
                    <td>${truncate(escapeHtml(post.content || ''), 50)}</td>
                    <td>${new Date(post.created_at).toLocaleString()}</td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary me-1" data-action="edit" data-id="${post.id}">Edit</button>
                        <button class="btn btn-sm btn-outline-danger" data-action="delete" data-id="${post.id}">Delete</button>
                    </td>
                </tr>
            `;
        });
        $postsTbody.html(rows);
    }

    function renderPagination(data) {
        if (!data.links) {
            $paginationDiv.empty();
            return;
        }

        let html = '<nav><ul class="pagination mb-0">';
        $.each(data.links, function (_, link) {
            if (!link.url) {
                html += `<li class="page-item disabled"><span class="page-link">${link.label}</span></li>`;
            } else if (link.active) {
                html += `<li class="page-item active"><span class="page-link">${link.label}</span></li>`;
            } else {
                html += `<li class="page-item"><a href="#" class="page-link" data-url="${link.url}">${link.label}</a></li>`;
            }
        });
        html += '</ul></nav>';
        $paginationDiv.html(html);
    }

    function loadPosts(url = null) {
        const fetchUrl = url || `${ROUTES.index}?search=${encodeURIComponent(currentSearch)}&per_page=${perPage}`;
        currentPageUrl = fetchUrl;

        $postsTbody.html('<tr><td colspan="4" class="text-center py-3">Loading...</td></tr>');
        $paginationDiv.empty();

        $.getJSON(fetchUrl)
            .done(function (data) {
                $('#total-posts').text(data.total ?? 0);
                renderRows(data);
                renderPagination(data);
            })
            .fail(function () {
                $postsTbody.html("<tr><td colspan='4' class='text-danger text-center py-3'>Error loading posts</td></tr>");
                $paginationDiv.empty();
            });
    }

    // Pagination click (delegated)
    $paginationDiv.on('click', 'a[data-url]', function (e) {
        e.preventDefault();
        const url = $(this).data('url');
        if (url) loadPosts(url);
    });

    // Search with debounce
    $searchInput.on('input', function () {
        clearTimeout(debounceTimer);
        currentSearch = $(this).val();
        debounceTimer = setTimeout(function () {
            loadPosts();
        }, 300);
    });

    // Open modal - Add
    $btnAddPost.on('click', function () {
        $postForm[0].reset();
        $postIdInput.val('');
        $errorsDiv.text('');
        $('#postModalLabel').text('Add Post');
        bsPostModal.show();
    });

    // Table actions - delegated
    $postsTbody.on('click', 'button', function () {
        const $btn = $(this);
        const id = $btn.data('id');
        const action = $btn.data('action');

        if (action === 'edit') {
            $.getJSON(ROUTES.show(id))
                .done(function (post) {
                    $postIdInput.val(post.id);
                    $titleInput.val(post.title);
                    $contentInput.val(post.content ?? '');
                    $errorsDiv.text('');
                    $('#postModalLabel').text('Edit Post');
                    bsPostModal.show();
                })
                .fail(function () {
                    alert('Unable to fetch post');
                });
        }

        if (action === 'delete') {
            if (!confirm('Are you sure?')) return;

            $.ajax({
                url: ROUTES.destroy(id),
                method: 'DELETE'
            }).done(function () {
                loadPosts(currentPageUrl);
            }).fail(function (jqXHR) {
                const err = jqXHR.responseJSON || {};
                alert(err.message || 'Delete failed');
            });
        }
    });

    // Submit create / update
    $postForm.on('submit', function (e) {
        e.preventDefault();
        $errorsDiv.text('');

        const id = $postIdInput.val();
        const payload = {
            title: $titleInput.val().trim(),
            content: $contentInput.val().trim()
        };

        const url = id ? ROUTES.update(id) : ROUTES.store;
        const method = id ? 'PUT' : 'POST';

        $.ajax({
            url: url,
            method: method,
            contentType: 'application/json',
            data: JSON.stringify(payload)
        })
        .done(function () {
            bsPostModal.hide();
            loadPosts(currentPageUrl);
        })
        .fail(function (jqXHR) {
            if (jqXHR.status === 422 && jqXHR.responseJSON) {
                const obj = jqXHR.responseJSON;
                const msg = Object.values(obj.errors || {}).flat().join(' ');
                $errorsDiv.text(msg);
                return;
            }
            const err = jqXHR.responseJSON || {};
            $errorsDiv.text(err.message || 'Save failed');
        });
    });

    // initial load
    loadPosts();
});
</script>
@endsection