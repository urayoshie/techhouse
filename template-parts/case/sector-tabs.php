<?php
// Case 一覧の1次カテゴリーのタブ（PC）とドロップダウン（SP）
// 呼び出し：get_template_part('template-parts/case/sector-tabs', null, array('current' => 選択中の1次カテゴリー WP_Term))
// ・全記事一覧（archive-case_post.php）では 'current' => null を渡し、「すべて」を選択中にする
// ・1次一覧（taxonomy-case_sector.php）では表示中の1次カテゴリーを渡す
// ・タブには公開記事のある1次カテゴリーだけを出す（functions.php の get_case_terms()）。1つもなければ何も出力しない
$current_sector = $args['current'];
$sector_terms   = get_case_terms('case_sector');
if (empty($sector_terms)) return;

$is_all = !($current_sector instanceof WP_Term); // 「すべて」が選択中か
?>
<!-- タブ（PC） -->
<div class="archive__tab sp-none">
  <ul class="archive__tab__list">
    <li class="archive__tab__item <?php echo $is_all ? 'is-active' : ''; ?>">
      <a href="<?php echo esc_url(home_url('/case/')); ?>">
        <p class="medium">すべて</p>
      </a>
    </li>

    <?php foreach ($sector_terms as $term) : ?>
      <li class="archive__tab__item <?php echo (!$is_all && $current_sector->term_id === $term->term_id) ? 'is-active' : ''; ?>">
        <a href="<?php echo esc_url(get_case_sector_url($term)); ?>">
          <p class="medium"><?php echo esc_html($term->name); ?></p>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</div>

<!-- SP用カスタムドロップダウン -->
<div class="archive__dropdown">
  <!-- 選択中のタブ -->
  <div class="archive__dropdown__selected archive__tab__item is-active">
    <p class="medium"><?php echo esc_html($is_all ? 'すべて' : $current_sector->name); ?></p>
    <span class="archive__dropdown__arrow"></span>
  </div>

  <!-- ドロップダウンリスト -->
  <ul class="archive__dropdown__list">
    <li class="archive__tab__item <?php echo $is_all ? 'is-active' : ''; ?>">
      <a href="<?php echo esc_url(home_url('/case/')); ?>">
        <p>すべて</p>
      </a>
    </li>
    <?php foreach ($sector_terms as $term) : ?>
      <li class="archive__tab__item <?php echo (!$is_all && $current_sector->term_id === $term->term_id) ? 'is-active' : ''; ?>">
        <a href="<?php echo esc_url(get_case_sector_url($term)); ?>">
          <p><?php echo esc_html($term->name); ?></p>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
