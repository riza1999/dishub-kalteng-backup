# CLAUDE.md

## Agent skills

### Issue tracker

Issues and specs live in GitHub Issues for `riza1999/dishub-kalteng-backup`, managed with the `gh` CLI. See `docs/agents/issue-tracker.md`.

### Triage labels

Default vocabulary: `needs-triage`, `needs-info`, `ready-for-agent`, `ready-for-human`, `wontfix`. See `docs/agents/triage-labels.md`.

### Domain docs

Single-context: one `CONTEXT.md` and `docs/adr/` at the repo root. See `docs/agents/domain.md`.

## UI Pelaporan

- Action button Tambah/Ubah (dan sejenisnya yang membuat atau mengubah data) wajib membuka `ResponsiveModal` (`resources/js/pelaporan/components/ResponsiveModal.jsx`): dialog di desktop, bottom sheet di mobile. Jangan pakai `<Link>` ke halaman `/create` atau `/edit`.
- Isian form diekstrak ke `resources/js/pelaporan/components/FormX.jsx` yang melayani Tambah dan Ubah (contoh: `FormSimpul`). Controller `index()` mengirim opsi dropdown dan atribut record yang dibutuhkan form Ubah. Beri `key={ubah?.id}` pada form Ubah agar nilai awal terisi ulang.
- Konfirmasi hapus tetap memakai `AlertDialog`.
- Halaman operator (Beranda, Laporan Harian, Jadwal Rutin, Posko, Laporan Posko, Ganti Password) punya panduan bergambar di `/pelaporan/panduan`. PR yang mengubah halaman itu wajib menjalankan `npm run panduan:screenshot` dan memperbarui teks di `resources/js/pelaporan/panduan/*.json` bila alurnya atau label tombolnya berubah. Lihat `docs/adr/0004-screenshot-panduan-dibuat-otomatis.md`.

## Design

`design.md` di root repo adalah spesifikasi desain yang diukur dari halaman live `https://mudikgratis.kalteng.go.id/` (token warna, tipografi, layout, komponen). Baca sebelum membuat atau mengubah UI yang harus selaras dengan halaman itu. Pakai token dari file itu, jangan menebak warna atau ukuran. Hanya keadaan base yang terukur; hover, fokus, dan mobile belum.

<!-- antislop:start -->
## antislop
For UI, copy, people, mobile layout, code comments, or a pixel clone from a reference, read these installed skill files directly (use these paths even if a same-named global skill exists):
- Core filter, UI, copy, or code comments: `antislop`: `.claude/skills/antislop/SKILL.md`
- UI / visual: `antislop-ui`: `.claude/skills/antislop-ui/SKILL.md`
- Copy & text: `antislop-copywriting`: `.claude/skills/antislop-copywriting/SKILL.md`
- People: `antislop-human`: `.claude/skills/antislop-human/SKILL.md`
- Mobile / responsive: `antislop-layoutmobile`: `.claude/skills/antislop-layoutmobile/SKILL.md`
- Code comments: `antislop-code`: `.claude/skills/antislop-code/SKILL.md`
- Pixel clone or measured design spec: `antislop-pixel`: `.claude/skills/antislop-pixel/SKILL.md`
Before starting UI, web, copy, or code comment work, follow the core's "Two Usage Modes" section in strict order: explicit session instruction first, then global preference, then ask. A session instruction always wins. For a resolved mode, say `antislop active: <mode> (session override).` or `antislop active: <mode> (global preference).` once before presenting findings or making edits, using the actual mode and source. Acknowledging the user's request without naming the source does not replace this notice. For a task with no UI, copy, interface, or comment surface, do not load or apply antislop and do not ask the mode question.
Only an explicit choice of antislop during or after selects a session mode. A request to review, audit, or avoid file edits does not select a mode; read the global preference in that case. Another skill's mode does not select antislop's mode.
If the mode is unresolved, ask during/after and end the response; wait for the answer before any UI review, planning, or concept. For read-only tasks, put the active-mode notice only at the start of the final answer, never in progress messages. For editing tasks, announce before the first edit and omit it from the final answer.
To update antislop later: `npx antislop-ai --update`, or run `npx antislop-ai` and pick Overwrite them.
<!-- antislop:end -->
