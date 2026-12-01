/*----------------------------------------------------------*/
/* Case 1次一覧：絞り込みモーダル（template-parts/case/filter-modal.php） */
/*----------------------------------------------------------*/
// 開く・閉じる・タグの選択・クリア・適用
// ・「適用」の数字：選択中のタグで絞り込んだときの記事数（タグを押すたびに数え直す）。何も選んでいないときは 0
// ・「適用」の数字が 0 のときは、適用ボタンを非活性（押せない）にする（0件の結果ページへは移動させない）
//   ただし、絞り込み中のページで何も選んでいないとき（クリアしたときなど）は押せる（適用で絞り込みなしの一覧へ戻る）
// ・絞り込みの条件：同じグループの中は「または」（OR）、グループ同士は「かつ」（AND）。functions.php の pre_get_posts と同じ条件
// ・タグはすべて押せる（0件になる組み合わせも選べる）
(function () {
  const modal = document.getElementById('filterModal');
  const openBtn = document.querySelector('.case-insights .filter_btn');
  if (!modal || !openBtn) return;

  // グループ（URLパラメータ名）の一覧。適用時のURLのパラメータもこの並び順にする（functions.php の get_case_filter_url() と同じ形）
  const TYPES = ['service', 'function'];

  const tags = modal.querySelectorAll('.filter_tag');
  const count = modal.querySelector('.filter_apply_btn__count');
  const applyBtn = modal.querySelector('.filter_apply_btn');
  const dataEl = document.getElementById('caseFilterData');
  const posts = dataEl ? JSON.parse(dataEl.textContent) : []; // 記事ごとの { service: [...], function: [...] }
  const isFiltered = modal.querySelector('.filter_tag[data-applied="1"]') !== null; // 今のURLで絞り込み中か

  // 選択中のタグのスラッグを、グループ（service / function）ごとに取得
  function getSelected() {
    const selected = {};
    TYPES.forEach(function (type) {
      selected[type] = [];
    });
    modal.querySelectorAll('.filter_tag.is-selected').forEach(function (tag) {
      selected[tag.dataset.type].push(tag.dataset.slug);
    });
    return selected;
  }

  // 適用ボタンの数字を、絞り込んだときの記事数にする
  // 何も選んでいないときは 0。数字が 0 のときは適用ボタンを非活性にする
  function updateCount() {
    const selected = getSelected();
    const hasSelection = TYPES.some(function (type) {
      return selected[type].length > 0;
    });
    if (!hasSelection) {
      count.textContent = 0;
      applyBtn.disabled = !isFiltered; // 絞り込み中なら、絞り込みの解除のために押せるようにする
      return;
    }
    const matched = posts.filter(function (post) {
      return TYPES.every(function (type) {
        if (selected[type].length === 0) return true; // このグループは条件なし
        return post[type].some(function (slug) {
          return selected[type].indexOf(slug) !== -1;
        });
      });
    });
    count.textContent = matched.length;
    applyBtn.disabled = matched.length === 0;
  }

  function setSelected(tag, selected) {
    tag.classList.toggle('is-selected', selected);
    tag.setAttribute('aria-pressed', selected ? 'true' : 'false');
  }

  function open() {
    // 選んだまま適用せずに閉じた場合もあるので、開くたびに今のURLの絞り込み状態に戻す
    tags.forEach(function (tag) {
      setSelected(tag, tag.dataset.applied === '1');
    });
    updateCount();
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
      setSelected(tag, !tag.classList.contains('is-selected'));
      updateCount();
    });
  });

  // クリア：すべての選択を解除（ページは移動しない）
  // 絞り込みなしのページでは適用ボタンが非活性になり、絞り込み中のページでは適用で絞り込みなしの一覧へ戻れる
  modal.querySelector('.filter_clear_btn').addEventListener('click', function () {
    tags.forEach(function (tag) {
      setSelected(tag, false);
    });
    updateCount();
  });

  // 適用：選択中のタグをURLパラメータにして移動（例：/case/startup/?service=bootup,bootup-listingon&function=growth-capital）
  // パラメータの並びはモーダルの並び順（functions.php の get_case_filter_url() と同じ形）。ページ送りは1ページ目に戻る
  applyBtn.addEventListener('click', function () {
    const selected = getSelected();
    const query = [];
    TYPES.forEach(function (type) {
      if (selected[type].length > 0) {
        query.push(type + '=' + selected[type].map(encodeURIComponent).join(','));
      }
    });
    // #case-list：移動後も1次の見出しの位置から表示する（ページの一番上に戻ってから下がる動きをなくす）
    window.location.href = modal.dataset.baseUrl + (query.length > 0 ? '?' + query.join('&') : '') + '#case-list';
  });
})();
