$(function () {
    const $menu = $('#ctxMenu');
    let currentEl = null;

    function hideMenu() {
        $menu.hide();
        currentEl = null;
    }

    function clampToViewport(x, y) {
        // must be visible to measure
        $menu.show();
        const menuW = $menu.outerWidth();
        const menuH = $menu.outerHeight();
        const vw = $(window).width();
        const vh = $(window).height();

        const cx = Math.min(x, vw - menuW - 8);
        const cy = Math.min(y, vh - menuH - 8);

        return { x: Math.max(8, cx), y: Math.max(8, cy) };
    }

    // Right click on selectable
    $(document).on('contextmenu', '.selectable', function (e) {
        e.preventDefault(); // stop browser menu

        currentEl = this;

        // If you want to mark selected:
        $('.selectable').removeClass('selected');
        $(this).addClass('selected');

        const pos = clampToViewport(e.clientX, e.clientY);
        $menu.css({ left: pos.x, top: pos.y }).show();
    });

    // Click menu item
    $(document).on('click', '#ctxMenu .ctx-item', function (e) {
        e.stopPropagation();

        const action = $(this).data('action');
        const $el = $(currentEl);

        if (!$el.length) return hideMenu();

        hideMenu();
    });

    $(document).on('click', function (e) {
        if ($(e.target).closest('#ctxMenu').length) return;
        hideMenu();
    });

    // Hide on scroll/resize/escape
    $(window).on('scroll resize', hideMenu);
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') hideMenu();
    });

    $(document).on('click', '.selectable', function (e) {
        $('.selectable').removeClass('selected');
        $(this).addClass('selected');
    });

    $(document).on('click', '#lite-lfm-select-file', function (e) {
        selectFile();
    });

    $(document).on('dblclick', '.selectable', function (e) {
        selectFile();
    });

    $(document).on('click', '#lite-lfm-download-file', function (e) {
        forceDownload(
            $('.selected').attr('data-downloadUrl'),
            $('.selected').data('name')
        );
    })

    $(document).on('click', '#lite-lfm-rename', async function (e) {
        const inputValue = $('.selected').data('name');
        const { value: name } = await Swal.fire({
            title: "Rename",
            input: "text",
            inputLabel: "filename",
            inputValue,
            showCancelButton: true,
            inputValidator: (value) => {
                if (!value) {
                    return "You need to write something!";
                }
            }
        });
    })

    $(document).on('click', '#lite-lfm-delete', function (e) {
        Swal.fire({
            title: "Are you sure?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "Deleted!",
                    text: "Your file has been deleted.",
                    icon: "success"
                });
            }
        });
    })

    $(document).on('click', '#lite-lfm-info', function (e) {
        const inputValue = $('.selected').data('name').split('.').shift();
        const path = $('.selected').data('path');
        const capacity = parseFloat($('.selected').data('size')).toFixed(2) + 'KB';
        const type = $('.selected').data('type');
        Swal.fire({
            title: inputValue,
            html: `
                <table style="width: 100%; text-align: left; font-size: 14px; line-height: 24px">
                <tr>
                    <td>Filename</td>
                    <td>${inputValue}</td>
                </tr>
                <tr>
                    <td>Path</td>
                    <td>${path}</td>
                </tr>
                <tr>
                    <td>Size</td>
                    <td>${capacity}</td>
                </tr>
                <tr>
                    <td>Type</td>
                    <td>${type}</td>
                </tr>
                </table>
              `,
        });
    })
});

function forceDownload(url, filename = '') {
    const a = document.createElement('a');
    a.href = url;
    a.download = filename; // optional
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
}


function selectFile() {
    $('.selected').each(function () {
        let url = $(this).data('path');
        window.parent.postMessage({
            url: url
        }, '*');
    })
}
