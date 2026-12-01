<!-- 事例（3次カテゴリーが PennyShot Club の Case 記事の最新4件。記事がないときはセクションごと非表示） -->
<?php
// 「もっと見る」：1次「startup」の一覧を PennyShot Club で絞り込んだ状態（/case/startup/?service=pennyshot-club）
// ※ PennyShot Club は1次「startup」でしか選べない（functions.php の get_case_excluded_service_slugs()）
$startup_term = get_term_by('slug', 'startup', 'case_sector');
$more_url     = $startup_term
  ? get_case_filter_url($startup_term, array('service' => array('pennyshot-club')))
  : home_url('/case/');

get_template_part('template-parts/case/related-section', null, array(
  'taxonomy' => 'case_service',
  'slug'     => 'pennyshot-club',
  'more_url' => $more_url,
));
