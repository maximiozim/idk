document.addEventListener("DOMContentLoaded", function() {

    const form = document.getElementById("registerForm");
    const fullName = document.getElementById("full_name");
    const studentGroup = document.getElementById("student_group");
    const telegramTag = document.getElementById("telegram_tag");
    const expectations = document.getElementById("expectations");
    const submitButton = document.getElementById("submit-button");
    const formMessage = document.getElementById("form-message");

    const fullNameError = document.getElementById("full_name_error");
    const studentGroupError = document.getElementById("student_group_error");
    const telegramTagError = document.getElementById("telegram_tag_error");
    const expectationsError = document.getElementById("expectations_error");
    const dateError = document.getElementById("date_error"); 
    
    const charCounter = document.getElementById("char-counter");
    
    const maxChars = 300;

    const nameRegex = /^[А-ЯІЇЄҐа-яіїєґ']+(\s[А-ЯІЇЄҐа-яіїєґ']+){1,2}$/;
    const groupRegex = /^[A-Za-zА-ЯІЇЄҐа-яіїєґ]{2}-[1-4][1-5]$/;
    const telegramRegex = /^@[A-Za-z0-9_]{5,32}$/;

    function validateField(field, regex, errorElement, errorMessage, isOptional = false) {
        let value = field.value.trim();
        if (isOptional && value === "") {
            field.classList.remove("invalid");
            errorElement.style.display = "none";
            return true;
        }
        if (regex.test(value)) {
            field.classList.remove("invalid");
            errorElement.style.display = "none";
            return true;
        } else {
            field.classList.add("invalid");
            errorElement.textContent = errorMessage;
            errorElement.style.display = "block";
            return false;
        }
    }

    function validateDates() {
        const checkedDates = document.querySelectorAll('input[name="event_dates[]"]:checked');
        if (checkedDates.length === 0) {
            dateError.textContent = "Будь ласка, обери хоча б одну дату.";
            dateError.style.display = "block";
            return false;
        } else {
            dateError.style.display = "none";
            return true;
        }
    }

    function validateExpectations() {
        let value = expectations.value;
        if (value.length > maxChars) {
            expectations.classList.add("invalid");
            expectationsError.textContent = `Занадто довго! Максимум ${maxChars} символів.`;
            expectationsError.style.display = "block";
            return false;
        } else {
            expectations.classList.remove("invalid");
            expectationsError.style.display = "none";
            return true;
        }
    }
    
    function handleGroupInput(e) {
        let value = e.target.value.toUpperCase().replace(/[^A-ZА-ЯІЇЄҐ0-9-]/g, '');
        
        if (value.length === 2 && !value.includes('-')) {
            value += '-';
        }
        if (value.length > 5) {
            value = value.substring(0, 5);
        }
        e.target.value = value;
    }
    
    function handleExpectationsInput(e) {
        const remaining = maxChars - e.target.value.length;
        charCounter.textContent = remaining;
        
        if (remaining < 0) {
            charCounter.classList.add("invalid");
        } else {
            charCounter.classList.remove("invalid");
        }
    }
    
    function clearValidation() {
        document.querySelectorAll('.error-message').forEach(el => el.style.display = 'none');
        document.querySelectorAll('.form-group input, .form-group textarea').forEach(el => el.classList.remove('invalid'));
        formMessage.style.display = 'none';
    }

    form.addEventListener("submit", async function(event) {
        event.preventDefault(); 
        
        let isNameValid = validateField(fullName, nameRegex, fullNameError, "Введіть коректне ПІБ (напр. 'Петренко Іван')");
        let isGroupValid = validateField(studentGroup, groupRegex, studentGroupError, "Формат групи: 'КН-31' (дві букви, тире, курс 1-4, група 1-5)");
        let isTelegramValid = validateField(telegramTag, telegramRegex, telegramTagError, "Тег має починатись з '@' і містити 5-32 літер/цифр", true);
        let isExpectationsValid = validateExpectations();
        let isDateValid = validateDates(); 

        if (!isNameValid || !isGroupValid || !isTelegramValid || !isExpectationsValid || !isDateValid) {
            return; 
        }

        submitButton.disabled = true;
        submitButton.textContent = "Відправка...";
        formMessage.style.display = "none";

        try {
            const formData = new FormData(form);
            const response = await fetch('register.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();

            if (data.success) {
                formMessage.innerHTML = "✅ Реєстрація успішна! Чекаємо на тебе."; // Змінено на innerHTML
                formMessage.className = "success";
                
                const selectedDates = Array.from(document.querySelectorAll('input[name="event_dates[]"]:checked'))
                                           .map(cb => cb.value); 

                let calendarLinksHTML = '<div class="calendar-links">';
                
                const eventTitle = "Кіно та Музика!";
                const eventLocation = "Технологічний Фаховий Коледж НУ «Львівська Політехніка»";

                if (selectedDates.includes("13.11")) {
                    const date13_start = "20251113T113000Z";
                    const date13_end = "20251113T153000Z"; // 4 години
                    const link13 = `https://www.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(eventTitle)}&dates=${date13_start}/${date13_end}&details=${encodeURIComponent('Подія від студради')}&location=${encodeURIComponent(eventLocation)}`;
                    calendarLinksHTML += `<a href="${link13}" target="_blank" class="calendar-button">📅 Додати 13.11 в Календар</a>`;
                }

                if (selectedDates.includes("17.11")) {
                    const date17_start = "20251117T120000Z";
                    const date17_end = "20251117T160000Z"; // 4 години
                    const link17 = `https://www.google.com/calendar/render?action=TEMPLATE&text=${encodeURIComponent(eventTitle)}&dates=${date17_start}/${date17_end}&details=${encodeURIComponent('Подія від студради')}&location=${encodeURIComponent(eventLocation)}`;
                    calendarLinksHTML += `<a href="${link17}" target="_blank" class="calendar-button">📅 Додати 17.11 в Календар</a>`;
                }
                
                calendarLinksHTML += '</div>';
                
                formMessage.innerHTML += calendarLinksHTML; 
                
                form.reset();
                charCounter.textContent = maxChars;
                charCounter.classList.remove("invalid");
                document.querySelectorAll('.form-group.floating-label label').forEach(label => {
                    label.style.top = '14px';
                    label.style.fontSize = '1rem';
                });
            } else {
                formMessage.innerHTML = `❌ <b>Помилка:</b><br>${data.errors.join('<br>')}`;
                formMessage.className = "error";
            }
        } catch (error) {
            formMessage.textContent = "❌ Сталася мережева помилка. Спробуйте пізніше.";
            formMessage.className = "error";
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = "Зареєструватись!";
            formMessage.style.display = "block";
        }
    });

    studentGroup.addEventListener('input', handleGroupInput);
    expectations.addEventListener('input', handleExpectationsInput);
});