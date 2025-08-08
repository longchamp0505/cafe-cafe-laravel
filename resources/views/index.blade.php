@include('layouts.header')

@include('layouts.sidebar') 

<main>
    <section class="bg_white">
        <h2>好きなロケーションを選ぼう</h2>
        <div class="cafe_local">
            <div class="box">
                <div class="info">
                    <div class="photo"><img src="img/intro1.jpg" alt="クラシック"></div>
                    <div class="text">クラシック</div>
                </div>
            </div>

            <div class="box">
                <div class="info">
                    <div class="photo"><img src="img/intro2.jpg" alt="バー"></div>
                    <div class="text">バー</div>
                </div>
            </div>

            <div class="box">
                <div class="info">
                    <div class="photo"><img src="img/intro3.jpg" alt="キャンプs"></div>
                    <div class="text">キャンプ</div>
                </div>
            </div>

            <div class="box">
                <div class="info">
                    <div class="photo"><img src="img/intro4.jpg" alt="リゾート"></div>
                    <div class="text">リゾート</div>
                </div>
            </div>
        </div>

        <div class="goto">
            <div class="goto_text">
                <h3>Go To Eats</h3>
                <p>キャンペーンを利用して、全国で食事しよう。<br>
                いつもと違う景色に囲まれてカラダもココロもリフレッシュ。
                </p>
            </div>
            <img src="img/goto.jpg" style="width:100%;border-radius:16px;">
        </div>
    </section>

    <section class="bg_black" id="cafe_exp">
        <h2 id="experience">カフェ作りを体験しよう</h2>
        <p>お店のエキスパートが案内するユニークな体験（直接対面型またはオンライン）。</p>
        <div class="cafe_exp">
            <div class="box">
                <div class="info">
                    <div class="photo"><img src="img/exp1.jpg" alt="ジョブ"></div>
                    <div class="text">ジョブ体験</div>
                    <p>カフェカウンターを体験しよう。</p>
                </div>
            </div>

            <div class="box">
                <div class="info">
                    <div class="photo"><img src="img/exp2.jpg" alt="レシピ"></div>
                    <div class="text">レシピ体験</div>
                    <p>美味しいレシピを考えてみよう。</p>
                </div>
            </div>

            <div class="box">
                <div class="info">
                    <div class="photo"><img src="img/exp3.jpg" alt="プロモーション"></div>
                    <div class="text">プロモーション体験</div>
                    <p>お店の宣伝を手伝ってみよう。</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg_white">
        <h2>全国のホストに仲間入りしよう</h2>
        <div class="cafe_host">
            <div class="box">
                <div class="info">
                    <div class="photo"><img src="img/host1.jpg" alt="ビジネス"></div>
                    <div class="text">ビジネス</div>
                </div>
            </div>

            <div class="box">
                <div class="info">
                    <div class="photo"><img src="img/host2.jpg" alt="コミュニティ"></div>
                    <div class="text">コミュニティ</div>
                </div>
            </div>

            <div class="box">
                <div class="info">
                    <div class="photo"><img src="img/host3.jpg" alt="食べ歩き"></div>
                    <div class="text">食べ歩き</div>
                </div>
            </div>
        </div>
    </section>
</main>

@include('layouts.footer')
