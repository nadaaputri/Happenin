import test from "node:test";
import assert from "node:assert/strict";

// Stub minimal browser globals sebelum memuat app.js di Node.
const domListeners = [];
globalThis.window = {
    location: { href: "http://localhost" },
    pageYOffset: 0,
    scrollTo() {},
};
globalThis.document = {
    addEventListener(event, cb) {
        if (event === "DOMContentLoaded") domListeners.push(cb);
    },
    getElementById() {
        return null;
    },
    querySelector() {
        return null;
    },
};

const { escapeHtml, renderEventCard, renderAdminRow } = await import(
    "../../resources/js/app.js"
);

test("escapeHtml meng-escape karakter HTML berbahaya dan aman untuk null/angka", () => {
    assert.equal(
        escapeHtml(`<script>alert("x" & 'y')</script>`),
        "&lt;script&gt;alert(&quot;x&quot; &amp; &#39;y&#39;)&lt;/script&gt;"
    );
    assert.equal(escapeHtml(null), "");
    assert.equal(escapeHtml(undefined), "");
    assert.equal(escapeHtml(42), "42");
});

test("renderEventCard merender data normal dengan struktur yang sama", () => {
    const html = renderEventCard({
        id: 7,
        judul: "Konser Bandung",
        deskripsi: "Acara musik akhir pekan di Bandung",
        tanggal_event: "2027-01-15",
        lokasi: "Gedung Sate",
        gambar: "poster.jpg",
        is_holiday: true,
        category: { nama: "Musik" },
    });

    assert.match(html, /src="\/img\/poster\.jpg"/);
    assert.match(html, /alt="Konser Bandung"/);
    assert.match(html, /Hari Libur/);
    assert.match(html, /Musik/);
    assert.match(html, /Konser Bandung/);
    assert.match(html, /Gedung Sate/);
    assert.match(html, /href="\/event\/7"/);
});

test("renderEventCard meng-escape payload XSS di seluruh field dinamis", () => {
    const payload = `<img src=x onerror="alert('xss')">`;
    const html = renderEventCard({
        id: 9,
        judul: payload,
        deskripsi: `<script>alert(1)</script>`,
        tanggal_event: "2027-01-15",
        lokasi: `Bandung" onclick="alert(2)`,
        gambar: `a.jpg" onerror="alert(3)`,
        is_holiday: false,
        category: { nama: `<b>Musik</b>` },
    });

    assert.doesNotMatch(html, /<script>/i);
    assert.doesNotMatch(html, /onerror="alert/);
    assert.doesNotMatch(html, /onclick="alert/);
    assert.match(html, /&lt;img src=x onerror=&quot;alert\(&#39;xss&#39;\)&quot;&gt;/);
    assert.match(html, /&lt;script&gt;alert\(1\)&lt;\/script&gt;/);
    assert.match(html, /&lt;b&gt;Musik&lt;\/b&gt;/);
});

test("renderAdminRow merender data normal, fallback No Image, dan meng-escape XSS", () => {
    const normalHtml = renderAdminRow(
        {
            id: 5,
            judul: "Pameran Seni",
            deskripsi: "Karya lokal",
            tanggal_event: "2027-02-01",
            lokasi: "Braga",
            gambar: null,
            category: null,
        },
        "tok123"
    );

    assert.match(normalHtml, /No Image/);
    assert.match(normalHtml, /Pameran Seni/);
    assert.match(normalHtml, /<td class="p-3 text-center">-<\/td>/);
    assert.match(normalHtml, /action="\/dashboard\/5"/);
    assert.match(normalHtml, /value="tok123"/);

    const xssHtml = renderAdminRow(
        {
            id: 6,
            judul: `<script>steal()</script>`,
            deskripsi: `<svg onload=alert(1)>`,
            tanggal_event: `2027-02-01<script>`,
            lokasi: `<b>Lokasi</b>`,
            gambar: null,
            category: { nama: `<img src=x onerror=alert(1)>` },
        },
        `" autofocus onfocus="alert(1)`
    );

    assert.doesNotMatch(xssHtml, /<script>/i);
    assert.doesNotMatch(xssHtml, /<svg/i);
    assert.doesNotMatch(xssHtml, /onfocus="alert/);
    assert.match(xssHtml, /&lt;script&gt;steal\(\)&lt;\/script&gt;/);
    assert.match(xssHtml, /&lt;svg onload=alert\(1\)&gt;/);
});

test("fetchEvents dan fetchAdminEvents meng-escape keyword saat hasil kosong", async () => {
    const xssKeyword = `<img src=x onerror=alert(1)>`;
    const eventsContainer = { innerHTML: "awal" };
    const dashboardTableBody = { innerHTML: "awal" };
    const listeners = {};

    globalThis.document.getElementById = (id) => {
        if (id === "search-input") {
            return {
                value: xssKeyword,
                addEventListener(ev, fn) {
                    listeners.public = fn;
                },
            };
        }
        if (id === "events-container") return eventsContainer;
        if (id === "dashboard-search-input") {
            return {
                value: xssKeyword,
                addEventListener(ev, fn) {
                    listeners.admin = fn;
                },
            };
        }
        if (id === "dashboard-table-body") return dashboardTableBody;
        return null;
    };
    globalThis.document.querySelector = () => ({
        getAttribute: () => "csrf-token",
    });

    const requestedUrls = [];
    globalThis.fetch = async (url) => {
        requestedUrls.push(url);
        return { json: async () => [] };
    };

    const origSetTimeout = globalThis.setTimeout;
    globalThis.setTimeout = (fn) => {
        fn();
        return 1;
    };
    try {
        domListeners.forEach((cb) => cb());
        listeners.public.call({ value: xssKeyword });
        listeners.admin.call({ value: xssKeyword });
        await new Promise((r) => origSetTimeout(r, 20));
    } finally {
        globalThis.setTimeout = origSetTimeout;
    }

    assert.equal(requestedUrls.length, 2);
    assert.doesNotMatch(eventsContainer.innerHTML, /<img src=x/i);
    assert.match(eventsContainer.innerHTML, /&lt;img src=x onerror=alert\(1\)&gt;/);
    assert.doesNotMatch(dashboardTableBody.innerHTML, /<img src=x/i);
    assert.match(dashboardTableBody.innerHTML, /&lt;img src=x onerror=alert\(1\)&gt;/);
});
