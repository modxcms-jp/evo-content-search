<?php
return [
    'returnResponse' => true,
    'placeholder-key' => 'ContentSearch',
    'mode' => 'like', // like|auto|fulltext（日本語のサイトは like がおすすめ）
    'limit' => 10,
    'summaryLength'=> 200,
    // 'minChars' => 2,
    'keyword' => 'keyword',
    // 'basicAuth' => 'username:password',
    'css'  => file_get_contents(__DIR__ . '/template/style.css'),
    'additionalKeywordField' => '',
    'indexTvs' => '', // この TV の値もインデックスに入れる（TV の名前をカンマ区切り。本文が空の記事も、TV に中身があれば入る）
    'templates' => '', // 検索するテンプレート（ID か名前をカンマ区切り。空ならすべて）
    'excludeTemplates' => '', // 検索しないテンプレート（ID か名前をカンマ区切り）
    'parents' => '', // この親とその下の記事だけを検索する（親の ID をカンマ区切り。空ならすべて）
    'paginateAlwaysShow' => false,
    'tplForm' => [
        'wrap'    => file_get_contents(__DIR__ . '/template/form.html'),
        'admin-widget' => file_get_contents(__DIR__ . '/template/admin-widget.html')
    ],
    'tplResults' => [
        'wrap'    => '<div>[+info+][+results+][+paginate+]</div>',
        'info'    => '<p>「<span class="search-highlight">[+keyword+]</span>」で検索した結果、[+total+]件の記事が見つかりました。[+time+]秒</p>',
        'result'  => file_get_contents(__DIR__ . '/template/result.html'),
        'highlight' => '<span class="highlighted-keyword">[+keyword+]</span>',
        'noResult' => '<p>記事はありません。</p>',
        'enoughCharResult' => '検索文字数が足りません。'
    ],
    'tplPaginate' => [
        'wrap'         => '<div class="paginate">[+prev+][+pages+][+next+]</div>',
        'prev'         => '<span class="prev"><a href="[+prev-link+]">前へ</a></span>',
        'linked-item'  => '<span><a href="[+url+]">[+num+]</a></span>',
        'current-item' => '<span class="current">[+num+]</span>',
        'next'         => '<span class="next"><a href="[+next-link+]">次へ</a></span>',
        'no-prev'      => '<span class="prev inactive">前へ</span>',
        'no-next'      => '<span class="next inactive">次へ</span>',
    ]
];
