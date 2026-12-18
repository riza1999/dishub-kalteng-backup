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
