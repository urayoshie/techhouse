/*----------------------------------------------------------*/
/* Case投稿の投稿画面（ブロックエディター）：1次・3次カテゴリーの選択欄 */
/*----------------------------------------------------------*/
// functions.php の enqueue_block_editor_assets で、Case投稿の投稿画面にだけ読み込む
// ・右サイドバーの「Case 1次カテゴリー」「Case 3次カテゴリー（サービス）」の欄を、ラジオボタン（1つだけ選べる）に差し替える
// ・1次を選ぶまでは3次を選べない。1次を選ぶと、その1次で使える3次だけを表示する
// ・1次を変えて、選択中の3次がその1次で使えなくなった場合は、3次の選択を外す
// ※ 2次（機能・領域）は複数選べるので、WordPress標準のチェックボックスのまま
// ※ 1次ごとに使えない3次は functions.php の get_case_excluded_service_slugs()（window.caseTermsConfig.excludedServices）
// ※ この欄からは新しいカテゴリーを追加できない。カテゴリーの追加は「Case投稿 → 各カテゴリー」の画面で行う
(function (wp) {
  const el = wp.element.createElement;
  const useEffect = wp.element.useEffect;
  const useSelect = wp.data.useSelect;
  const useDispatch = wp.data.useDispatch;
  const RadioControl = wp.components.RadioControl;
  const Spinner = wp.components.Spinner;
  const excludedServices = (window.caseTermsConfig && window.caseTermsConfig.excludedServices) || {};

  // カテゴリーの一覧（作成順）
  const termQuery = { per_page: -1, orderby: 'id', order: 'asc', context: 'view' };

  // 1次・3次の一覧と、選択中のタームIDを取得
  function useCaseTerms() {
    return useSelect(function (select) {
      const core = select('core');
      const editor = select('core/editor');
      return {
        sectors: core.getEntityRecords('taxonomy', 'case_sector', termQuery),
        services: core.getEntityRecords('taxonomy', 'case_service', termQuery),
        sectorIds: editor.getEditedPostAttribute('case_sector') || [],
        serviceIds: editor.getEditedPostAttribute('case_service') || [],
      };
    }, []);
  }

  // ラジオボタンの欄（terms：選べるカテゴリー、selectedId：選択中のタームID）
  function termRadio(terms, selectedId, onChange) {
    return el(RadioControl, {
      selected: selectedId ? String(selectedId) : '',
      options: terms.map(function (term) {
        return { label: term.name, value: String(term.id) };
      }),
      onChange: function (value) {
        onChange(Number(value));
      },
    });
  }

  // 1次カテゴリーの欄
  function SectorSelector() {
    const data = useCaseTerms();
    const editPost = useDispatch('core/editor').editPost;
    if (!data.sectors) return el(Spinner);

    return termRadio(data.sectors, data.sectorIds[0], function (id) {
      editPost({ case_sector: [id] });
    });
  }

  // 3次カテゴリー（サービス）の欄
  function ServiceSelector() {
    const data = useCaseTerms();
    const editPost = useDispatch('core/editor').editPost;

    // 選択中の1次と、その1次で使える3次
    const sector = data.sectors
      ? data.sectors.find(function (term) {
          return term.id === data.sectorIds[0];
        })
      : null;
    const excluded = sector ? excludedServices[sector.slug] || [] : [];
    const allowed =
      sector && data.services
        ? data.services.filter(function (term) {
            return excluded.indexOf(term.slug) === -1;
          })
        : [];
    const selectedId = data.serviceIds[0];
    const isSelectedAllowed = allowed.some(function (term) {
      return term.id === selectedId;
    });

    // 1次を変えて、選択中の3次がその1次で使えなくなったら、3次の選択を外す
    useEffect(
      function () {
        if (sector && data.services && selectedId && !isSelectedAllowed) {
          editPost({ case_service: [] });
        }
      },
      [sector, data.services, selectedId, isSelectedAllowed]
    );

    if (!data.sectors || !data.services) return el(Spinner);
    if (!sector) {
      return el('p', { style: { margin: 0, color: '#757575' } }, '先に1次カテゴリーを選択してください。');
    }
    return termRadio(allowed, isSelectedAllowed ? selectedId : null, function (id) {
      editPost({ case_service: [id] });
    });
  }

  // 右サイドバーのカテゴリー欄を差し替える（1次・3次以外はそのまま）
  wp.hooks.addFilter('editor.PostTaxonomyType', 'techhouse/case-terms', function (OriginalComponent) {
    return function (props) {
      if (props.slug === 'case_sector') return el(SectorSelector);
      if (props.slug === 'case_service') return el(ServiceSelector);
      return el(OriginalComponent, props);
    };
  });
})(window.wp);
