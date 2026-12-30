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
    querySelectorAll() {
        return [];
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

test("renderEventCard merender struktur lengkap memakai image_url dan fallback tanpa gambar/kategori", () => {
    const longDesc = "A".repeat(120);
    const fullHtml = renderEventCard({
        id: 7,
        judul: "Konser Bandung",
        deskripsi: longDesc,
        tanggal_event: "2027-01-15",
        lokasi: "Gedung Sate",
        image_url: "http://localhost/img/poster.jpg",
        is_holiday: true,
        category: { nama: "Musik" },
    });

    assert.match(fullHtml, /<div class="event-card /);
    assert.match(fullHtml, /<img src="http:\/\/localhost\/img\/poster\.jpg" alt="Konser Bandung"/);
    assert.match(fullHtml, />Musik<\/span>/);
    assert.match(fullHtml, /15 Januari 2027/);
    assert.match(fullHtml, />Hari Libur<\/span>/);
    assert.match(fullHtml, /<h4[^>]*>\s*Konser Bandung\s*<\/h4>/);
    assert.match(fullHtml, /<span class="truncate">Gedung Sate<\/span>/);
    assert.match(fullHtml, new RegExp(`${"A".repeat(100)}\\.\\.\\.`));
    assert.doesNotMatch(fullHtml, new RegExp("A".repeat(101)));
    assert.match(fullHtml, /<a href="\/event\/7"[\s\S]*Lihat Detail[\s\S]*<\/a>/);

    const minimalHtml = renderEventCard({
        id: 8,
        judul: "Workshop",
        deskripsi: "",
        tanggal_event: "2027-01-18",
        lokasi: "Dago",
        image_url: null,
        is_holiday: false,
        category: null,
    });

    assert.doesNotMatch(minimalHtml, /<img /);
    assert.match(minimalHtml, /🖼️/);
    assert.match(minimalHtml, />Hari Kerja<\/span>/);
    assert.match(minimalHtml, /href="\/event\/8"/);
});

test("renderEventCard meng-escape payload XSS dan menolak skema image_url berbahaya", () => {
    const html = renderEventCard({
        id: `9" onclick="alert(4)`,
        judul: `<img src=x onerror="alert('xss')">`,
        deskripsi: `<script>alert(1)</script>`,
        tanggal_event: "2027-01-15",
        lokasi: `Bandung" onclick="alert(2)`,
        image_url: `http://localhost/img/a.jpg" onerror="alert(3)`,
        is_holiday: false,
        category: { nama: `<b>Musik</b>` },
    });

    assert.doesNotMatch(html, /<script>/i);
    assert.doesNotMatch(html, /onerror="alert/);
    assert.doesNotMatch(html, /onclick="alert/);
    assert.match(html, /src="http:\/\/localhost\/img\/a\.jpg&quot; onerror=&quot;alert\(3\)"/);
    assert.match(html, /href="\/event\/9&quot; onclick=&quot;alert\(4\)"/);
    assert.match(html, /&lt;img src=x onerror=&quot;alert\(&#39;xss&#39;\)&quot;&gt;/);
    assert.match(html, /&lt;script&gt;alert\(1\)&lt;\/script&gt;/);
    assert.match(html, /&lt;b&gt;Musik&lt;\/b&gt;/);

    for (const badUrl of ["javascript:alert(1)", "data:image/svg+xml,<svg>", "//evil.example/x.jpg"]) {
        const blocked = renderEventCard({
            id: 10,
            judul: "Event",
            deskripsi: "",
            tanggal_event: "2027-01-15",
            lokasi: "Bandung",
            image_url: badUrl,
            is_holiday: false,
            category: null,
        });
        assert.doesNotMatch(blocked, /<img /);
        assert.match(blocked, /🖼️/);
    }
});

test("renderAdminRow merender struktur 7 kolom lengkap memakai image_url dan fallback No Image", () => {
    const withImage = renderAdminRow(
        {
            id: 4,
            judul: "Festival Kopi",
            deskripsi: "Kopi khas Jabar",
            tanggal_event: "2027-02-10",
            lokasi: "Gasibu",
            image_url: "http://localhost/img/kopi.png",
            category: { nama: "Kuliner" },
        },
        "tok456"
    );

    assert.equal((withImage.match(/<td\b/g) || []).length, 7);
    assert.match(withImage, /<img src="http:\/\/localhost\/img\/kopi\.png" alt="Festival Kopi" class="w-24 h-24 object-cover">/);
    assert.match(withImage, /<td class="p-3">Festival Kopi<\/td>/);
    assert.match(withImage, /Kopi khas Jabar/);
    assert.match(withImage, /<td class="p-3 text-center">Kuliner<\/td>/);
    assert.match(withImage, /<td class="p-3 text-center">2027-02-10<\/td>/);
    assert.match(withImage, /<td class="p-3 text-center">Gasibu<\/td>/);
    assert.match(withImage, /<a href="\/dashboard\/4\/edit"/);
    assert.match(withImage, /<form action="\/dashboard\/4"[\s\S]*method="POST"/);
    assert.match(withImage, /onsubmit="return confirm\('Yakin ingin menghapus\?'\)"/);
    assert.match(withImage, /<input type="hidden" name="_token" value="tok456">/);
    assert.match(withImage, /<input type="hidden" name="_method" value="DELETE">/);
    assert.match(withImage, /Delete/);

    const withoutImage = renderAdminRow(
        {
            id: 5,
            judul: "Pameran Seni",
            deskripsi: "Karya lokal",
            tanggal_event: "2027-02-01",
            lokasi: "Braga",
            image_url: null,
            category: null,
        },
        "tok123"
    );

    assert.doesNotMatch(withoutImage, /<img /);
    assert.match(withoutImage, /<span class="text-gray-400">No Image<\/span>/);
    assert.match(withoutImage, /<td class="p-3 text-center">-<\/td>/);
});

test("renderAdminRow meng-escape payload XSS di teks dan atribut serta menolak skema image_url berbahaya", () => {
    const xssHtml = renderAdminRow(
        {
            id: `6" onclick="alert(1)`,
            judul: `<script>steal()</script>`,
            deskripsi: `<svg onload=alert(1)>`,
            tanggal_event: `2027-02-01<script>`,
            lokasi: `<b>Lokasi</b>`,
            image_url: `http://localhost/img/b.jpg" onerror="alert(2)`,
            category: { nama: `<img src=x onerror=alert(1)>` },
        },
        `" autofocus onfocus="alert(1)`
    );

    assert.doesNotMatch(xssHtml, /<script>/i);
    assert.doesNotMatch(xssHtml, /<svg/i);
    assert.doesNotMatch(xssHtml, /onerror="alert/);
    assert.doesNotMatch(xssHtml, /onclick="alert/);
    assert.doesNotMatch(xssHtml, /onfocus="alert/);
    assert.match(xssHtml, /src="http:\/\/localhost\/img\/b\.jpg&quot; onerror=&quot;alert\(2\)"/);
    assert.match(xssHtml, /href="\/dashboard\/6&quot; onclick=&quot;alert\(1\)\/edit"/);
    assert.match(xssHtml, /action="\/dashboard\/6&quot; onclick=&quot;alert\(1\)"/);
    assert.match(xssHtml, /value="&quot; autofocus onfocus=&quot;alert\(1\)"/);
    assert.match(xssHtml, /&lt;script&gt;steal\(\)&lt;\/script&gt;/);
    assert.match(xssHtml, /&lt;svg onload=alert\(1\)&gt;/);

    const jsSchemeRow = renderAdminRow(
        {
            id: 11,
            judul: "Event",
            deskripsi: "",
            tanggal_event: "2027-02-01",
            lokasi: "Bandung",
            image_url: "javascript:alert(1)",
            category: null,
        },
        "tok"
    );
    assert.doesNotMatch(jsSchemeRow, /<img /);
    assert.match(jsSchemeRow, /No Image/);
});

test("fetchEvents dan fetchAdminEvents meng-escape keyword saat hasil kosong", async () => {
    const xssKeyword = `<img src=x onerror=alert(1)>`;
    const eventsContainer = { innerHTML: "awal" };
    const dashboardTableBody = { innerHTML: "awal" };
    const publicListeners = [];
    const listeners = {};

    globalThis.document.querySelectorAll = (selector) => {
        if (selector === ".js-search-input") {
            return [0, 1].map(() => ({
                value: xssKeyword,
                addEventListener(ev, fn) {
                    if (ev === "keyup") publicListeners.push(fn);
                },
            }));
        }
        return [];
    };
    globalThis.document.getElementById = (id) => {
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
        assert.equal(publicListeners.length, 2);
        publicListeners[0].call({ value: xssKeyword });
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
