{{-- resources/views/pages/partials/congrats_c5.blade.php --}}
{{-- CONGRATS CARD 5: Royal Arch (photo upload + PNG download) --}}

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700;900&family=Poppins:wght@400;600;700&display=swap">

<style>
.col-card.c5-col { min-width: min(100%, 380px); }
.c5-wrap { width: 100%; max-width: 480px; margin: 20px auto 0; container-type: inline-size; }

/* Sab sizes cqw me hain: card har screen par same proportion me rahega */
.congrats-c5 {
    position: relative;
    width: 100cqw;
    height: 125cqw;
    overflow: hidden;
    background: #4a0d24;
    font-family: 'Poppins', sans-serif;
}
.congrats-c5 * { box-sizing: border-box; margin: 0; padding: 0; }
.congrats-c5 > div { position: absolute; }

.congrats-c5 .c5-frame {
    top: 2cqw; left: 2cqw; right: 2cqw; bottom: 19cqw;
    border: 0.4cqw solid #d9ad52;
}
.congrats-c5 .c5-logo {
    top: 4.5cqw; left: 4.5cqw;
    width: 32cqw; height: 12cqw;
    background: #fff; border-radius: 2cqw;
    display: flex; align-items: center; justify-content: center;
}
.congrats-c5 .c5-logo img { max-width: 28cqw; max-height: 10cqw; width: auto; height: auto; }
.congrats-c5 .c5-stars {
    top: 6.5cqw; right: 6cqw;
    color: #f2cf7a; font-size: 5.5cqw; line-height: 1.4; letter-spacing: 1cqw;
}

.congrats-c5 .c5-arch {
    top: 20cqw; left: 19cqw;
    width: 62cqw; height: 59cqw;
    padding: 1cqw;
    background: #d9ad52;
    border-radius: 31cqw 31cqw 3cqw 3cqw;
}
.congrats-c5 .c5-photo {
    position: relative;
    width: 60cqw; height: 57cqw;
    overflow: hidden;
    background: #6b1a37;
    border-radius: 30cqw 30cqw 2cqw 2cqw;
    cursor: pointer;
}
.congrats-c5 .c5-photo img {
    display: none;
    width: 100%; height: 100%;
    border-radius: 30cqw 30cqw 2cqw 2cqw;
}
.congrats-c5 .c5-photo.has-photo img { display: block; }
.congrats-c5 .c5-photo.has-photo .c5-placeholder { display: none; }
.congrats-c5 .c5-placeholder {
    position: absolute; inset: 0;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    color: #f2cf7a; font-size: 3.4cqw; font-weight: 600;
}
.congrats-c5 .c5-placeholder b { font-size: 10cqw; font-weight: 400; line-height: 1.2; }

.congrats-c5 .c5-title {
    top: 81.5cqw; left: 0; width: 100%;
    text-align: center; white-space: nowrap;
    font-family: 'Cinzel', serif; font-weight: 900;
    font-size: 7.4cqw; line-height: 1.3;
    color: #f2cf7a;
}
.congrats-c5 .c5-line {
    top: 92.8cqw; left: 36cqw;
    width: 28cqw; height: 0.4cqw;
    background: #d9ad52;
}
.congrats-c5 .c5-tagline {
    top: 95.5cqw; left: 8cqw; right: 8cqw;
    text-align: center; color: #fbe9ee;
    font-size: 3.1cqw; line-height: 1.6;
}

.congrats-c5 .c5-footer {
    left: 0; bottom: 0;
    width: 100%; height: 17cqw;
    background: #fff;
    border-top: 1cqw solid #d9ad52;
    display: flex; align-items: center; justify-content: space-between;
    gap: 3cqw; padding: 0 4cqw;
}
.congrats-c5 .c5-dealer { min-width: 0; }
.congrats-c5 .c5-name { color: #4a0d24; font-weight: 700; font-size: 3.6cqw; line-height: 1.3; }
.congrats-c5 .c5-city { color: #555; font-weight: 600; font-size: 2.8cqw; line-height: 1.5; }
.congrats-c5 .c5-phone {
    flex-shrink: 0;
    background: #e60012; color: #fff;
    border-radius: 10cqw; padding: 2cqw 3.5cqw;
    font-weight: 700; font-size: 3.3cqw; line-height: 1.4;
}

.c5-actions { display: flex; gap: 10px; margin-top: 14px; justify-content: center; }
.c5-actions button {
    border: none; border-radius: 12px; padding: 10px 20px;
    color: #fff; font-size: 14px; font-weight: 600; cursor: pointer;
}
.c5-actions button:disabled { opacity: 0.6; cursor: wait; }
.c5-upload-btn { background: #003399; }
.c5-download-btn { background: #10b981; }
</style>

<div class="col-card c5-col">
    <div class="c5-wrap">
        <div class="congrats-c5" id="c5Card">
            <div class="c5-frame"></div>

            <div class="c5-logo">
                <img src="{{ !empty($company->logoImages) ? asset('company_logo/' . $company->logoImages) : asset('company_logo/default.jpg') }}" alt="Company logo">
            </div>
            <div class="c5-stars">★★★</div>

            <div class="c5-arch">
                <div class="c5-photo" id="c5Photo">
                    <img id="c5Img" alt="Uploaded photo">
                    <div class="c5-placeholder" data-html2canvas-ignore="true">
                        <b>+</b>
                        <span>Click to upload photo</span>
                    </div>
                </div>
            </div>

            <div class="c5-title">CONGRATULATIONS</div>
            <div class="c5-line"></div>
            <div class="c5-tagline">
                Your hard work has made this moment truly special.<br>
                Wishing you many more milestones ahead!
            </div>

            <div class="c5-footer">
                <div class="c5-dealer">
                    <div class="c5-name">{{ $company->companyName ?? '' }}</div>
                    <div class="c5-city">{{ $company->city ?? '' }}</div>
                </div>
                <div class="c5-phone">{{ $company->mobileNo ?? '' }}</div>
            </div>
        </div>
    </div>

    <input type="file" accept="image/*" id="c5Input" hidden>

    <div class="c5-actions">
        <button type="button" class="c5-upload-btn" id="c5UploadBtn">
            <i class="fa-solid fa-camera"></i> Upload Photo
        </button>
        <button type="button" class="c5-download-btn" id="c5DownloadBtn">
            <i class="fa-solid fa-download"></i> Download PNG
        </button>
    </div>
</div>

<script>
(function () {
    var input  = document.getElementById('c5Input');
    var photo  = document.getElementById('c5Photo');
    var img    = document.getElementById('c5Img');
    var card   = document.getElementById('c5Card');
    var dlBtn  = document.getElementById('c5DownloadBtn');

    function pick() { input.click(); }
    photo.addEventListener('click', pick);
    document.getElementById('c5UploadBtn').addEventListener('click', pick);

    // Photo ko frame ke ratio (60:57) me center-crop karte hain,
    // taaki downloaded PNG me photo stretch na ho
    input.addEventListener('change', function () {
        var file = input.files && input.files[0];
        if (!file) return;

        var url = URL.createObjectURL(file);
        var source = new Image();

        source.onload = function () {
            var ratio = 60 / 57;
            var sw = source.width, sh = source.height;
            if (sw / sh > ratio) sw = sh * ratio;
            else sh = sw / ratio;

            var canvas = document.createElement('canvas');
            canvas.width = 1200;
            canvas.height = Math.round(1200 / ratio);
            canvas.getContext('2d').drawImage(
                source,
                (source.width - sw) / 2, (source.height - sh) / 2, sw, sh,
                0, 0, canvas.width, canvas.height
            );

            img.src = canvas.toDataURL('image/jpeg', 0.92);
            photo.classList.add('has-photo');
            URL.revokeObjectURL(url);
            input.value = '';
        };
        source.onerror = function () {
            URL.revokeObjectURL(url);
            input.value = '';
            abmShowToast('Could not read the selected image.', 'error');
        };
        source.src = url;
    });

    dlBtn.addEventListener('click', function () {
        if (!photo.classList.contains('has-photo')) {
            abmShowToast('Please upload a photo first.', 'error');
            return;
        }
        dlBtn.disabled = true;

        document.fonts.ready
            .then(function () {
                return html2canvas(card, { scale: 3, useCORS: true, backgroundColor: null, logging: false });
            })
            .then(function (canvas) {
                var link = document.createElement('a');
                link.download = 'congratulations_card_2.png';
                link.href = canvas.toDataURL('image/png');
                link.click();
                abmShowToast('PNG Downloaded!', 'success');
            })
            .catch(function (err) {
                abmShowToast('Download failed: ' + err.message, 'error');
                console.error(err);
            })
            .finally(function () {
                dlBtn.disabled = false;
            });
    });
})();
</script>