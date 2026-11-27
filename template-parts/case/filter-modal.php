<?php
// Case 1次一覧（taxonomy-case_sector.php）の絞り込みモーダル
// 呼び出し：get_template_part('template-parts/case/filter-modal', null, array('sector' => 表示中の1次カテゴリー WP_Term))
// 開閉・選択・クリアの動きは assets/js/case-filter.js
// ※ 適用ボタンでの絞り込み、タグの活性・非活性、選択数の上限などのルールは今後追加する
$sector = $args['sector'];

// モーダルに表示するグループ（デザインの並び順：サービス（3次）→ 機能・領域（2次））
// data-type は絞り込みURLのパラメータ名（?service=…&function=…）に合わせている
$groups = array(
  array(
    'title' => 'サービス',
    'type'  => 'service',
    'terms' => get_case_filter_terms('case_service', $sector->slug),
  ),
  array(
    'title' => '機能・領域',
    'type'  => 'function',
    'terms' => get_case_filter_terms('case_function', $sector->slug),
  ),
);
?>
<div class="filter_modal" id="filterModal" role="dialog" aria-modal="true" aria-labelledby="filterModalTitle">
  <div class="filter_modal__overlay"></div>
  <div class="filter_modal__content">
    <div class="filter_modal__header">
      <p class="filter_modal__title bold" id="filterModalTitle">絞り込み</p>
      <button class="filter_modal__close" type="button" aria-label="閉じる"></button>
    </div>

    <div class="filter_modal__body">
      <?php foreach ($groups as $group) : ?>
        <?php if (!empty($group['terms'])) : ?>
          <div class="filter_modal__group">
            <p class="filter_modal__group__title bold"><?php echo esc_html($group['title']); ?></p>
            <ul class="filter_modal__list">
              <?php foreach ($group['terms'] as $term) : ?>
                <li>
                  <button class="filter_tag" type="button" aria-pressed="false" data-type="<?php echo esc_attr($group['type']); ?>" data-slug="<?php echo esc_attr($term->slug); ?>">
                    <?php echo esc_html($term->name); ?>
                  </button>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <div class="filter_modal__footer">
      <button class="filter_clear_btn" type="button">クリア</button>
      <button class="filter_apply_btn" type="button">
        適用<span class="filter_apply_btn__count">0</span>
      </button>
    </div>
  </div>
</div>
