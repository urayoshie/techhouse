<?php get_header(); ?>

<?php
// /case/{1次}/ の一覧（2次・3次の一覧ページは持たず、functions.php の template_redirect で /case/{1次}/ へリダイレクトしている）
// 2次・3次での絞り込みは、絞り込みモーダルで行い、URLパラメータで表す（例：/case/startup/?service=bootup&function=growth-capital）
// 記事の絞り込み自体は functions.php の pre_get_posts で行っている
$current_sector = get_queried_object();

// 選択中の絞り込み条件（functions.php の get_case_selected_filters()）
$selected_filters = get_case_selected_filters($current_sector->slug);
$selected_count   = count($selected_filters['service']) + count($selected_filters['function']);

// 公開記事のある1次カテゴリー（functions.php の get_case_terms()）
$terms = get_case_terms('case_sector');
?>

<!-- メディア一覧（taxonomy-media_category.php）と同じ見た目にするため、id はメディア一覧と共通の media_post を使用 -->
<main id="media_post" class="case-insights">
  <div class="p_header">
    <?php get_template_part('template-parts/p-header'); ?>
    <div class="inner">
      <div class="sec_title">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/common/title.png" alt="">
        <div class="sec_title_text">
          <h1>Case</h1>
          <p class="sec_title_jp">事例</p>
        </div>
      </div>
    </div>
  </div>

  <section class="section-archive section">
    <div class="inner">

      <div class="news_contents">
        <?php if (!empty($terms)) : ?>
          <!-- タブ（1次カテゴリー） -->
          <div class="archive__tab sp-none">
            <ul class="archive__tab__list">
              <li class="archive__tab__item">
                <a href="<?php echo esc_url(home_url('/case/')); ?>">
                  <p class="medium">すべて</p>
                </a>
              </li>

              <?php foreach ($terms as $term) : ?>
                <li class="archive__tab__item <?php echo ($current_sector->term_id == $term->term_id) ? 'is-active' : ''; ?>">
                  <a href="<?php echo esc_url(home_url(get_case_term_path(array($term)))); ?>">
                    <p class="medium"><?php echo esc_html($term->name); ?></p>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>

          <!-- SP用カスタムドロップダウン（1次カテゴリー） -->
          <div class="archive__dropdown">
            <!-- 選択中のタブ -->
            <div class="archive__dropdown__selected archive__tab__item is-active">
              <p class="medium"><?php echo esc_html($current_sector->name); ?></p>
              <span class="archive__dropdown__arrow"></span>
            </div>

            <!-- ドロップダウンリスト -->
            <ul class="archive__dropdown__list">
              <li class="archive__tab__item">
                <a href="<?php echo esc_url(home_url('/case/')); ?>">
                  <p>すべて</p>
                </a>
              </li>
              <?php foreach ($terms as $term) : ?>
                <li class="archive__tab__item <?php echo ($current_sector->term_id == $term->term_id) ? 'is-active' : ''; ?>">
                  <a href="<?php echo esc_url(home_url(get_case_term_path(array($term)))); ?>">
                    <p><?php echo esc_html($term->name); ?></p>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <!-- カテゴリー名 + 絞り込みボタン -->
        <!-- .case_section__cat-title・.filter_btn は common.scss の既存スタイル（旧試作で用意されていたもの）を使用 -->
        <!-- id="case-list"：絞り込みの適用・解除でページが切り替わった後、この見出しの位置から表示するための目印 -->
        <div class="case_section__cat-title mt-60" id="case-list">
          <h2><?php echo esc_html($current_sector->name); ?></h2>
          <!-- 絞り込みモーダルを開くボタン -->
          <?php
          // この1次カテゴリーに公開記事が1件もないときは、ボタンを非活性（disabled）にする
          // ※ 絞り込み結果の件数ではなく、1次カテゴリー全体の公開記事数（$current_sector->count）で判定する
          // ※ 非活性ではなく非表示にする可能性あり。その場合は $has_case_posts が false のときにボタンを出力しないようにする
          $has_case_posts = ($current_sector->count > 0);
          ?>
          <!-- 絞り込み中は is-filtered（黒いボタン）にして、絞り込んだ結果の記事数を表示する（モーダルの「適用」の数字と同じ） -->
          <!-- チップの × で条件を外すとページが移動するので、移動先で記事数が数え直される -->
          <button class="filter_btn<?php echo $selected_count > 0 ? ' is-filtered' : ''; ?>" type="button" <?php disabled(!$has_case_posts); ?>>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/case/filter_alt.svg" alt="">
            <p class="medium">絞り込み</p>
            <?php if ($selected_count > 0) : ?>
              <span class="filter_btn__count"><?php echo esc_html($wp_query->found_posts); ?></span>
            <?php endif; ?>
          </button>
        </div>

        <!-- 選択中の絞り込み条件（× を押すと、その条件だけ外した一覧へ移動） -->
        <?php if ($selected_count > 0) : ?>
          <ul class="case-filter-chips mt-24">
            <?php foreach ($selected_filters as $param => $terms) : ?>
              <?php foreach ($terms as $term) : ?>
                <?php
                // この条件だけ外したURL
                $remaining = array();
                foreach ($selected_filters as $p => $ts) {
                  $remaining[$p] = array_diff(wp_list_pluck($ts, 'slug'), $p === $param ? array($term->slug) : array());
                }
                ?>
                <li>
                  <a class="case-filter-chips__item" href="<?php echo esc_url(get_case_filter_url($current_sector, $remaining) . '#case-list'); ?>" aria-label="<?php echo esc_attr($term->name); ?>の絞り込みを解除">
                    <?php echo esc_html($term->name); ?>
                  </a>
                </li>
              <?php endforeach; ?>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>

        <!-- 絞り込みモーダル -->
        <?php get_template_part('template-parts/case/filter-modal', null, array('sector' => $current_sector, 'selected' => $selected_filters)); ?>

        <!-- 記事リスト -->
        <?php if (have_posts()) : ?>
          <ul class="archive__list mt-24 pb-4">
            <?php while (have_posts()) : the_post(); ?>
              <?php get_template_part('template-parts/case/card'); ?>
            <?php endwhile; ?>
          </ul>
        <?php elseif ($selected_count > 0) : ?>
          <!-- 絞り込んだ結果が0件のとき -->
          <!-- モーダルでは0件になる条件で適用できないので、URLを直接開いたときや、適用後に記事が非公開になったときだけ表示される -->
          <p class="center no-post mt-60">まだ投稿がありません</p>
        <?php endif; ?>
        <?php // 絞り込みなしで記事が0件のときにテキスト（「準備中」など）を表示する場合は、すぐ上の endif の直前に「else :」を追加し、その中に入れる ?>
      </div>

      <!-- ページネーション -->
      <?php if ($wp_query->max_num_pages > 1) : ?>
        <div class="pagenation">
          <?php
          $args = array(
            'mid_size' => 3,
            'prev_text' => ' ',
            'next_text' => ' ',
            'screen_reader_text' => ' ',
          );

          the_posts_pagination($args);
          ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <?php get_sidebar('contact'); ?>

</main>

<!-- 絞り込みモーダルの動き（このページだけで読み込む） -->
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/case-filter.js" defer></script>

<?php get_footer(); ?>
