(() => {
  const form = document.getElementById('post-form');
  const store = document.getElementById('content');
  if (!form || !window.Quill) return;

  const quill = new Quill('#quill', {
    theme: 'snow',
    placeholder: 'Viết nội dung bài ở đây… Có thể dán chữ và ảnh từ Word.',
    modules: {
      toolbar: {
        container: [
          [{ header: [2, 3, false] }],
          ['bold', 'italic', 'underline', 'strike'],
          [{ list: 'ordered' }, { list: 'bullet' }],
          ['blockquote', 'link', 'image'],
          [{ align: [] }],
          ['clean']
        ],
        handlers: { image: pickImage }
      }
    }
  });
  if (store.value.trim()) quill.clipboard.dangerouslyPasteHTML(store.value);

  async function upload(blob, name) {
    const fd = new FormData();
    fd.append('image', blob, name || 'anh.png');
    const res = await fetch(EDITOR.upload, { method: 'POST', body: fd, headers: { 'X-CSRF-Token': EDITOR.csrf } });
    const data = await res.json().catch(() => ({ error: 'Máy chủ trả lỗi khi tải ảnh.' }));
    if (!res.ok || !data.url) throw new Error(data.error || 'Tải ảnh không thành công.');
    return data.url;
  }

  function pickImage() {
    const input = document.createElement('input');
    input.type = 'file';
    input.accept = 'image/jpeg,image/png,image/webp,image/gif';
    input.onchange = async () => {
      const file = input.files[0];
      if (!file) return;
      const range = quill.getSelection(true);
      try {
        const url = await upload(file, file.name);
        quill.insertEmbed(range.index, 'image', url, 'user');
        quill.setSelection(range.index + 1);
      } catch (e) { alert(e.message); }
    };
    input.click();
  }

  // Ảnh dán trực tiếp (base64) -> tải lên máy chủ rồi thay đường dẫn
  let busy = false;
  async function uploadPasted() {
    if (busy) return;
    const imgs = [...quill.root.querySelectorAll('img[src^="data:"]')];
    if (!imgs.length) return;
    busy = true;
    for (const img of imgs) {
      try {
        const blob = await (await fetch(img.src)).blob();
        img.src = await upload(blob, 'anh-dan.' + (blob.type.split('/')[1] || 'png'));
      } catch (e) { img.remove(); alert(e.message); }
    }
    busy = false;
  }
  quill.on('text-change', () => setTimeout(uploadPasted, 50));

  // Xem trước ảnh bìa
  const ci = document.getElementById('cover-input');
  ci?.addEventListener('change', () => {
    const f = ci.files[0], img = document.getElementById('cover-img');
    if (!f || !img) return;
    img.src = URL.createObjectURL(f); img.hidden = false;
    document.getElementById('cover-empty')?.remove();
  });

  // Cảnh báo khi rời trang chưa lưu
  let dirty = false;
  quill.on('text-change', (_d, _o, src) => { if (src === 'user') dirty = true; });
  form.addEventListener('input', () => { dirty = true; });
  addEventListener('beforeunload', e => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });

  form.addEventListener('submit', e => {
    if (form.querySelector('img[src^="data:"]') || busy) {
      e.preventDefault(); alert('Ảnh đang được tải lên, vui lòng đợi vài giây rồi bấm lại.'); return;
    }
    const empty = quill.getText().trim() === '' && !quill.root.querySelector('img');
    store.value = empty ? '' : quill.getSemanticHTML().replace(/&nbsp;|\u00a0/g, ' ');
    dirty = false;
  });
})();
