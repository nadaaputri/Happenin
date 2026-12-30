import "./bootstrap.js";

const HTML_ESCAPE_MAP = {
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#39;",
};

export function escapeHtml(value) {
    return String(value ?? "").replace(
        /[&<>"']/g,
        (char) => HTML_ESCAPE_MAP[char],
    );
}

function safeImageUrl(url) {
    if (typeof url !== "string") return "";
    const trimmed = url.trim();
    return /^(https?:\/\/|\/(?!\/))/i.test(trimmed) ? escapeHtml(trimmed) : "";
}

export function renderEventCard(event) {
    const dateObj = new Date(event.tanggal_event);
    const dateStr = dateObj.toLocaleDateString("id-ID", {
        day: "numeric",
        month: "long",
        year: "numeric",
    });

    const safeTitle = escapeHtml(event.judul);
    const imgUrl = safeImageUrl(event.image_url);
    const imgDisplay = imgUrl
        ? `<img src="${imgUrl}" alt="${safeTitle}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">`
        : `<div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400"><span class="text-4xl">🖼️</span></div>`;

    const categoryBadge = event.category
        ? `<span class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm text-blue-800 text-xs font-bold px-2.5 py-1 rounded shadow-sm">${escapeHtml(event.category.nama)}</span>`
        : "";

    const holidayBadge = event.is_holiday
        ? '<span class="text-xs px-2 py-1 rounded bg-red-100 text-red-600 font-semibold">Hari Libur</span>'
        : '<span class="text-xs px-2 py-1 rounded bg-green-100 text-green-600 font-semibold">Hari Kerja</span>';

    const deskripsi = escapeHtml(
        event.deskripsi ? event.deskripsi.substring(0, 100) : "",
    );

    return `
    <div class="event-card bg-white rounded-lg shadow-md overflow-hidden flex flex-col h-full hover:shadow-xl transition-shadow duration-300">
        <div class="relative h-48 bg-gray-200 overflow-hidden group">
            ${imgDisplay}
            ${categoryBadge}
        </div>
        <div class="p-5 flex flex-col flex-grow">
            <div class="text-sm font-bold text-orange-600 mb-1 uppercase tracking-wide">
                ${escapeHtml(dateStr)}
            </div>
            <div class="mb-2">
                ${holidayBadge}
            </div>
            <h4 class="text-xl font-bold text-gray-900 mb-2 line-clamp-2 leading-tight min-h-[3rem]">
                ${safeTitle}
            </h4>
            <p class="text-sm text-gray-500 mb-4 flex items-center">
                <span class="mr-1.5 grayscale">📍</span> 
                <span class="truncate">${escapeHtml(event.lokasi)}</span>
            </p>
            <p class="text-sm text-gray-600 line-clamp-3 mb-4 flex-grow">
                ${deskripsi}...
            </p>
            <div class="mt-auto pt-4 border-t border-gray-100">
                <a href="/event/${escapeHtml(event.id)}" 
                   class="block w-full text-center bg-transparent border border-indigo-600 text-indigo-600 font-semibold py-2 px-4 rounded hover:bg-indigo-600 hover:text-white transition-all duration-300">
                    Lihat Detail
                </a>
            </div>
        </div>
    </div>
    `;
}

export function renderAdminRow(event, csrfToken) {
    const safeTitle = escapeHtml(event.judul);
    const imgUrl = safeImageUrl(event.image_url);
    const imgDisplay = imgUrl
        ? `<img src="${imgUrl}" alt="${safeTitle}" class="w-24 h-24 object-cover">`
        : `<span class="text-gray-400">No Image</span>`;

    const categoryName = escapeHtml(event.category ? event.category.nama : "-");
    const safeId = escapeHtml(event.id);

    return `
    <tr class="border-t">
        <td class="p-3">
            ${imgDisplay}
        </td>
        <td class="p-3">${safeTitle}</td>
        <td class="p-3 text-center max-w-xs">
            <p class="line-clamp-3 text-gray-600">
                ${escapeHtml(event.deskripsi || "")}
            </p>
        </td>
        <td class="p-3 text-center">${categoryName}</td>
        <td class="p-3 text-center">${escapeHtml(event.tanggal_event)}</td>
        <td class="p-3 text-center">${escapeHtml(event.lokasi)}</td>
        <td class="p-3 text-center space-x-2">
            
            <a href="/dashboard/${safeId}/edit"
               class="text-blue-600 hover:underline">
               Edit
            </a>

            <form action="/dashboard/${safeId}"
                  method="POST"
                  class="inline"
                  onsubmit="return confirm('Yakin ingin menghapus?')">
                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                <input type="hidden" name="_method" value="DELETE">

                <button type="submit" class="text-red-600 hover:underline">
                    Delete
                </button>
            </form>

        </td>
    </tr>
    `;
}

//Script Live Search untuk Landing Page
document.addEventListener("DOMContentLoaded", function () {
    const searchInputs = document.querySelectorAll(".js-search-input");
    const eventsContainer = document.getElementById("events-container");
    const paginationContainer = document.getElementById("pagination-container");

    if (!searchInputs.length || !eventsContainer) return;

    const originalContent = eventsContainer.innerHTML;
    let timeout = null;

    searchInputs.forEach((searchInput) => {
        searchInput.addEventListener("keyup", function () {
            const keyword = this.value;

            clearTimeout(timeout);

            if (keyword.length === 0) {
                eventsContainer.innerHTML = originalContent;
                if (paginationContainer)
                    paginationContainer.style.display = "block";
                return;
            }

            if (keyword.length > 0) {
                // Scroll otomatis ke daftar event saat mulai mengetik
                const eventsList = document.getElementById("events-list");
                if (eventsList) {
                    const navHeight = 80;
                    const top =
                        eventsList.getBoundingClientRect().top +
                        window.pageYOffset -
                        navHeight;
                    window.scrollTo({ top, behavior: "smooth" });
                }
            }

            timeout = setTimeout(() => {
                fetchEvents(keyword);
            }, 500);
        });
    });

    function fetchEvents(keyword) {
        eventsContainer.innerHTML =
            '<div class="col-span-full text-center py-10 text-gray-500">Mencari event...</div>';
        if (paginationContainer) paginationContainer.style.display = "none";

        fetch(`/ajax/search?keyword=${encodeURIComponent(keyword)}`)
            .then((response) => response.json())
            .then((data) => {
                eventsContainer.innerHTML =
                    data.length > 0
                        ? data.map(renderEventCard).join("")
                        : `
                    <div class="col-span-full text-center py-12">
                        <div class="bg-gray-100 rounded-xl p-8 inline-block">
                            <span class="text-4xl">😔</span>
                            <p class="text-gray-500 text-lg mt-2">Tidak ditemukan event dengan kata kunci "${escapeHtml(keyword)}".</p>
                        </div>
                    </div>`;
            })
            .catch((error) => {
                console.error("Error:", error);
                eventsContainer.innerHTML =
                    '<div class="col-span-full text-center text-red-500">Terjadi kesalahan saat memuat data.</div>';
            });
    }
});

// Script Live Search untuk Dashboard Admin
document.addEventListener("DOMContentLoaded", function () {
    const dashboardInput = document.getElementById("dashboard-search-input");
    const dashboardTableBody = document.getElementById("dashboard-table-body");

    // Pastikan elemen ada sebelum menjalankan script
    if (!dashboardInput || !dashboardTableBody) return;

    const originalTableContent = dashboardTableBody.innerHTML;
    let timeout = null;

    dashboardInput.addEventListener("keyup", function () {
        const keyword = this.value;

        clearTimeout(timeout);

        // Jika input kosong, kembalikan tabel ke kondisi awal
        if (keyword.length === 0) {
            dashboardTableBody.innerHTML = originalTableContent;
            return;
        }

        // Delay pencarian (debounce) agar tidak spam request
        timeout = setTimeout(() => {
            fetchAdminEvents(keyword);
        }, 500);
    });

    function fetchAdminEvents(keyword) {
        // Tampilkan loading di dalam tabel
        dashboardTableBody.innerHTML = `
            <tr class="border-t">
                <td colspan="7" class="p-3 text-center text-gray-500">Mencari data...</td>
            </tr>`;

        // Panggil Route AJAX Admin yang sudah Anda buat di web.php
        fetch(`/ajax/admin/search?keyword=${encodeURIComponent(keyword)}`)
            .then((response) => response.json())
            .then((data) => {
                const csrfToken =
                    document
                        .querySelector('meta[name="csrf-token"]')
                        ?.getAttribute("content") ?? "";

                dashboardTableBody.innerHTML =
                    data.length > 0
                        ? data
                              .map((event) => renderAdminRow(event, csrfToken))
                              .join("")
                        : `
                    <tr class="border-t">
                        <td colspan="7" class="p-3 text-center text-gray-500">
                            Tidak ditemukan event dengan kata kunci "${escapeHtml(keyword)}".
                        </td>
                    </tr>`;
            })
            .catch((error) => {
                console.error("Error:", error);
                dashboardTableBody.innerHTML = `
                    <tr class="border-t">
                        <td colspan="7" class="p-3 text-center text-red-500">Gagal memuat data.</td>
                    </tr>`;
            });
    }
});
