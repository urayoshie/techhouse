<?php
// Case 1次一覧（taxonomy-case_sector.php）の絞り込みモーダル
// 呼び出し：get_template_part('template-parts/case/filter-modal', null, array('sector' => 表示中の1次カテゴリー WP_Term, 'selected' => get_case_selected_filters() の戻り値))
// 開閉・選択・クリア・適用の動き、「適用」の数字（絞り込んだときの記事数）の計算は assets/js/case-filter.js
// ※ タグはすべて押せる（記事が0件になる組み合わせも選べる）。ただし「適用」の数字が 0 のときは適用ボタンを押せない
$sector   = $args['sector'];
$selected = $args['selected'];

// モーダルに表示するグループ（デザインの並び順：サービス（3次）→ 機能・領域（2次））
// タグは、この1次の公開記事で使われているカテゴリーだけ（functions.php の get_case_used_filter_terms()）
// data-type は絞り込みURLのパラメータ名（?service=…&function=…）に合わせている
$groups = array(
  array(
    'title' => 'サービス',
    'type'  => 'service',
    'terms' => get_case_used_filter_terms('case_service', $sector->slug),
  ),
  array(
    'title' => '機能・領域',
    'type'  => 'function',
    'terms' => get_case_used_filter_terms('case_function', $sector->slug),
  ),
);
?>
<div class="filter_modal" id="filterModal" role="dialog" aria-modal="true" aria-labelledby="filterModalTitle" data-base-url="<?php echo esc_url(get_case_sector_url($sector)); ?>">
  <div class="filter_modal__overlay"></div>
  <div class="filter_modal__content">
    <div class="filter_modal__header">
      <p class="filter_modal__title bold" id="filterModalTitle">絞り込み</p>
      <button class="filter_modal__close" type="button" aria-label="閉じる"></button>
    </div>

    <div class="filter_modal__body">
      <?php foreach ($groups as $group) : ?>
        <?php if (!empty($group['terms'])) : ?>
          <?php $applied_slugs = wp_list_pluck($selected[$group['type']], 'slug'); ?>
          <div class="filter_modal__group">
            <p class="filter_modal__group__title bold"><?php echo esc_html($group['title']); ?></p>
            <?php // data-applied：今のURLで絞り込み中のタグは "1"、それ以外は "0"（JSで、モーダルを開いたときにこの状態に戻す。assets/js/case-filter.js） ?>
            <ul class="filter_modal__list">
              <?php foreach ($group['terms'] as $term) : ?>
                <?php $is_applied = in_array($term->slug, $applied_slugs, true); ?>
                <li>
                  <button class="filter_tag<?php echo $is_applied ? ' is-selected' : ''; ?>" type="button" aria-pressed="<?php echo $is_applied ? 'true' : 'false'; ?>" data-type="<?php echo esc_attr($group['type']); ?>" data-slug="<?php echo esc_attr($term->slug); ?>" data-applied="<?php echo $is_applied ? '1' : '0'; ?>">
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
      <!-- 数字（絞り込んだときの記事数）が 0 のときは非活性。JSで切り替える -->
      <button class="filter_apply_btn" type="button" disabled>
        適用<span class="filter_apply_btn__count">0</span>
      </button>
    </div>
  </div>

  <!-- 「適用」の数字を数えるためのデータ（この1次の公開記事ごとの3次・2次のスラッグ。functions.php の get_case_filter_count_data()） -->
  <script type="application/json" id="caseFilterData"><?php echo wp_json_encode(get_case_filter_count_data($sector->slug)); ?></script>
</div>
