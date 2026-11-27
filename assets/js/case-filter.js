/*----------------------------------------------------------*/
/* Case 1次一覧：絞り込みモーダル（template-parts/case/filter-modal.php） */
/*----------------------------------------------------------*/
// 開く・閉じる・タグの選択・クリアのみ
// ※ 適用ボタンでの絞り込み、タグの活性・非活性、選択数の上限などのルールは今後追加する
(function () {
  const modal = document.getElementById('filterModal');
  const openBtn = document.querySelector('.case-insights .filter_btn');
  if (!modal || !openBtn) return;

  const tags = modal.querySelectorAll('.filter_tag');
  const count = modal.querySelector('.filter_apply_btn__count');

  // 適用ボタンの数字を、選択中のタグの数にする
  function updateCount() {
    count.textContent = modal.querySelectorAll('.filter_tag.is-selected').length;
  }

  function open() {
    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden'; // 背景のページがスクロールしないようにする
  }

  function close() {
    modal.classList.remove('is-open');
    document.body.style.overflow = '';
  }

  openBtn.addEventListener('click', open);
  modal.querySelector('.filter_modal__close').addEventListener('click', close);
  modal.querySelector('.filter_modal__overlay').addEventListener('click', close);
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modal.classList.contains('is-open')) close();
  });

  // タグの選択・選択解除
  tags.forEach(function (tag) {
    tag.addEventListener('click', function () {
      const selected = tag.classList.toggle('is-selected');
      tag.setAttribute('aria-pressed', selected ? 'true' : 'false');
      updateCount();
    });
  });

  // クリア：すべての選択を解除
  modal.querySelector('.filter_clear_btn').addEventListener('click', function () {
    tags.forEach(function (tag) {
      tag.classList.remove('is-selected');
      tag.setAttribute('aria-pressed', 'false');
    });
    updateCount();
  });
})();
