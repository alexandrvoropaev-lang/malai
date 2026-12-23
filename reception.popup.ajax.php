

<div class="form-reception">

<form name="SIMPLE_FORM_3" action="/mail.php" method="POST" enctype="multipart/form-data"><input type="hidden" name="sessid" id="sessid" value="" /><input type="hidden" name="WEB_FORM_ID" value="3" /><div class="form-reception__flx">
	<div class="form-reception__title">Запишитесь на прием</div>
	<input type="text" name="form_text_9" value="" class="form-input required" placeholder="* Ваше имя" required />
	<input type="text" name="form_text_10" value="" class="form-input required" placeholder="* Ваш телефон" required />
	<textarea name="form_textarea_12" value="" class="form-control" placeholder="Комментарий" rows=""></textarea>
	<input type="text" name="form_text_14" value="" class="form-input" placeholder="Служебное поле" />
	<input type="text" name="form_text_31" value="" class="form-input" placeholder="Страница перехода" />
	<button class="form-submit" type="submit" name="web_form_submit" value="Сохранить">Отправить</button>
</div>
<div class="checkbox mt-20">
	<input type="checkbox" id="13" name="form_checkbox_SIMPLE_QUESTION_319[]" value="13">
	<label for="13"> <span>Даю согласие на <a href="/soglasie.pdf" target="_blank">обработку своих персональных данных</a>, <a href="/soglasie_ya_m.pdf" target="_blank">согласие на обработку данных сервисом Яндекс Метрика</a>. Ознакомиться с <a href="/politika.pdf" target="_blank">Политикой конфиденциальности персональных данных</a>.</span></label>
	<div class="checkbox-error" style="color: #fff; display: none !important; margin-top: 10px;">Для продолжения поставьте галочку</div>
</div>
</form>               
    <script>
    $(function(){
        $('input[name="form_text_10"]').attr('type', 'tel').mask("+7 999 999 99 99");
        $('input[name="form_text_14"]').hide();
        $('input[name="form_text_31"]').hide();
        var page3 = window.location.href;
        var pageInput = document.querySelector('input[name="form_text_31"]');
        pageInput.value = page3;
        
        // Проверка при отправке формы
        $('form[name="SIMPLE_FORM_3"]').on('submit', function(e) {
            var name = $('input[name="form_text_9"]').val().trim();
            var phone = $('input[name="form_text_10"]').val().trim();
            var checkbox = $('#13');
            var errorMessage = $('.checkbox-error');
            
            // Если имя и телефон заполнены
            if (name !== '' && phone !== '') {
                // Но галочка не стоит - показываем ошибку и не отправляем
                if (!checkbox.is(':checked')) {
                    e.preventDefault();
                    errorMessage.show();
                    return false;
                }
            }
            // Если что-то не заполнено - пусть браузер сам показывает ошибки
        });

        // Скрываем сообщение при клике на чекбокс
        $('#13').on('click', function() {
            $('.checkbox-error').hide();
        });
    });
    </script>
</div>

