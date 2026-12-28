jQuery(window).on("elementor/frontend/init", function () {
  elementorFrontend.hooks.addAction(
    "frontend/element_ready/rform.default",
    function ($scope, $) {
      // Hindari inisialisasi berulang pada widget yang sama.
      if ($scope.data("rform-submit-initialized")) {
        return;
      }
      $scope.data("rform-submit-initialized", true);
      const AJAX_URL = romethemeform_ajax_url.ajax_url;
      const NONCE = romethemeform_ajax_url.nonce;
      /**
       * Memulihkan tombol submit ke kondisi semula.
       */
      function restoreButton($button, originalHTML) {
        $button.prop("disabled", false).html(originalHTML);
      }
      /**
       * Mengubah tombol ke kondisi loading.
       */
      function setButtonLoading($button) {
        $button
          .prop("disabled", true)
          .html(
            '<div class="loading"><div id="loading"></div>Sending...</div>',
          );
      }

      /**
       * Mengubah kumpulan input form menjadi object.
       * File tidak diproses di sini karena harus diunggah terpisah.
       */
      function serializeForm($form) {
        const result = {};

        $form.serializeArray().forEach(function (item) {
          if (item.name === "g-recaptcha-response") {
            return;
          }

          if (result[item.name] !== undefined) {
            if (!Array.isArray(result[item.name])) {
              result[item.name] = [result[item.name]];
            }

            result[item.name].push(item.value);
          } else {
            result[item.name] = item.value;
          }
        });

        return result;
      }

      /**
       * Mengambil semua file yang benar-benar dipilih.
       * Mendukung input file multiple dan beberapa field file.
       */
      function getSelectedFiles($form) {
        const files = [];

        $form.find('input[type="file"]').each(function () {
          const input = this;

          if (!input.files || input.files.length === 0) {
            return;
          }

          Array.from(input.files).forEach(function (file) {
            files.push({
              file: file,
              fieldName: input.name || input.id || "file",
            });
          });
        });

        return files;
      }

      /**
       * Validasi custom select.
       */
      function validateSelects($form) {
        $form.find(".rform-select").each(function () {
          const $select = $(this);

          if (!$select.is("[required]")) {
            return;
          }

          const value = $select
            .closest(".rform-select-container")
            .find(".rform-select-input")
            .val();

          $select.attr(
            "aria-invalid",
            value === "" || value == null ? "true" : "false",
          );
        });
      }

      /**
       * Validasi radio dan checkbox.
       */
      function validateCustomGroups($form) {
        // Radio: valid apabila ada pilihan pada grup wajib.
        $form.find(".rform-input[type=radio][required]").each(function () {
          const $radio = $(this);
          const name = $radio.attr("name");

          if (!name) {
            return;
          }

          const $group = $form
            .find(".rform-input[type=radio]")
            .filter(function () {
              return this.name === name;
            });

          const valid = $group.filter(":checked").length > 0;

          $group.attr("aria-invalid", valid ? "false" : "true");
        });

        // Checkbox: validasi jumlah pilihan minimum dan maksimum.
        $form.find(".rform-checkbox-button[required]").each(function () {
          const $container = $(this);

          const $inputs = $container.find('.rform-input[type="checkbox"]');

          if (!$inputs.length) {
            return;
          }

          const minValue = parseInt($container.attr("data-min"), 10);
          const maxValue = parseInt($container.attr("data-max"), 10);

          const min = Number.isFinite(minValue) ? minValue : 1;
          const max = Number.isFinite(maxValue) ? maxValue : null;

          const checkedCount = $inputs.filter(":checked").length;

          const valid =
            checkedCount >= min && (max === null || checkedCount <= max);

          $inputs.attr("aria-invalid", valid ? "false" : "true");
        });
      }

      /**
       * Memeriksa validitas native HTML dan atribut aria-invalid.
       */
      function isFormValid($form) {
        const formElement = $form[0];

        if (!formElement.checkValidity()) {
          $form.find(":invalid").attr("aria-invalid", "true");
          return false;
        }

        return $form.find('[aria-invalid="true"]').length === 0;
      }

      function extractErrorMessage(payload, fallback) {
        if (!payload) {
          return fallback;
        }
        if (typeof payload === "string") {
          return payload;
        }
        if (typeof payload.message === "string" && payload.message) {
          return payload.message;
        }
        if (typeof payload.error === "string" && payload.error) {
          return payload.error;
        }
        return fallback;
      }

      /**
       * Upload file melalui AJAX menggunakan FormData.
       *
       * Backend harus menangani action "rformuploadfile"
       * dan mengembalikan daftar file hasil upload.
       */
      function uploadFiles($form, formId, files) {
        return new Promise(function (resolve, reject) {
          const formData = new FormData();

          formData.append("action", "rformuploadfile");
          formData.append("id", formId);
          formData.append("nonce", NONCE);

          files.forEach(function (item, index) {
            formData.append("files[]", item.file, item.file.name);
            formData.append("field_names[]", item.fieldName);
            formData.append("file_indexes[]", String(index));
          });

          $.ajax({
            type: "POST",
            url: AJAX_URL,
            data: formData,
            processData: false,
            contentType: false,

            success: function (response) {
              if (!response || response.success !== true) {
                reject(
                  new Error(
                    extractErrorMessage(
                      response && response.data,
                      "Upload file gagal.",
                    ),
                  ),
                );
                return;
              }

              const uploadedFiles = response.data && response.data.files;

              if (!Array.isArray(uploadedFiles)) {
                reject(
                  new Error(
                    "Response upload tidak memiliki daftar files yang valid.",
                  ),
                );
                return;
              }

              if (uploadedFiles.length !== files.length) {
                reject(
                  new Error("Jumlah file yang berhasil diunggah tidak sesuai."),
                );
                return;
              }

              resolve(uploadedFiles);
            },

            error: function (jqXHR, textStatus, errorThrown) {
              reject(
                new Error(
                  extractErrorMessage(
                    jqXHR.responseJSON && jqXHR.responseJSON.data,
                    errorThrown || textStatus || "Upload file gagal.",
                  ),
                ),
              );
            },
          });
        });
      }

      /**
       * Mengirim data form setelah proses upload selesai,
       * atau langsung mengirim jika tidak ada file.
       */
      function sendingForm(data) {
        return new Promise(function (resolve, reject) {
          $.ajax({
            type: "POST",
            url: AJAX_URL,
            data: data,

            success: function (response) {
              if (response && response.success === true) {
                resolve(response);
              } else {
                reject(
                  new Error(
                    extractErrorMessage(
                      response && response.data,
                      "Form gagal dikirim.",
                    ),
                  ),
                );
              }
            },

            error: function (jqXHR, textStatus, errorThrown) {
              reject(
                new Error(
                  extractErrorMessage(
                    jqXHR.responseJSON && jqXHR.responseJSON.data,
                    errorThrown || textStatus || "Submit form gagal.",
                  ),
                ),
              );
            },
          });
        });
      }

      /**
       * Menangani keseluruhan alur submit.
       */
      async function handleSubmit($button) {
        const $form = $button.closest("form");

        if (!$form.length) {
          return;
        }

        // Mencegah submit ganda.
        if ($form.data("rform-submitting")) {
          return;
        }

        if ($form.hasClass("rform-dsb")) {
          $form.find(".require-login").css("display", "block");
          return;
        }

        validateSelects($form);
        validateCustomGroups($form);

        if (!isFormValid($form)) {
          return;
        }

        const formId = $form.attr("data-form");

        if (!formId) {
          return;
        }

        const originalHTML = $button.html();

        // Informasi dasar untuk seluruh custom event.
        const eventData = {
          form: $form[0],
          formId: formId,
          button: $button[0],
        };

        let status = "pending";
        let response = null;
        let error = null;
        let formData = null;

        // Tandai form sedang diproses.
        $form.data("rform-submitting", true);

        setButtonLoading($button);

        try {
          /**
           * EVENT: BEFORE SEND
           * Dipanggil sebelum upload file dan submit AJAX.
           */
          $form.trigger("rtmform_before_submit", [eventData]);

          formData = serializeForm($form);

          const files = getSelectedFiles($form);

          // File hanya diunggah jika memang ada file yang dipilih.
          if (files.length > 0) {
            const uploadedFiles = await uploadFiles($form, formId, files);

            // Kelompokkan file berdasarkan nama input.
            files.forEach(function (item, index) {
              const fieldName = item.fieldName;

              if (!fieldName) {
                return;
              }

              if (!Array.isArray(formData[fieldName])) {
                formData[fieldName] = [];
              }

              formData[fieldName].push(uploadedFiles[index]);
            });
          }

          // Pertahankan token reCAPTCHA v2 atau v3 jika tersedia.
          let captchaToken = "";
          const $recaptchaV3 = $form.find(".rform-recaptcha-token").first();
          const $recaptchaV2 = $form.find(".rform-recaptcha-v2").first();

          if ($recaptchaV3.length) {
            const siteKey = $recaptchaV3.data("sitekey");
            if (
              siteKey &&
              typeof generateRecaptchaToken === "function" &&
              typeof grecaptcha !== "undefined"
            ) {
              captchaToken = await generateRecaptchaToken("submit", siteKey);
              $recaptchaV3.val(captchaToken);
            } else {
              captchaToken = $recaptchaV3.val() || "";
            }
          } else if ($recaptchaV2.length) {
            const widgetId = $recaptchaV2.data("recaptcha-widget-id");
            if (typeof grecaptcha !== "undefined") {
              captchaToken =
                widgetId !== undefined
                  ? grecaptcha.getResponse(widgetId)
                  : grecaptcha.getResponse();
            } else {
              captchaToken =
                $form.find('textarea[name="g-recaptcha-response"]').val() || "";
            }
          }

          const dataSending = {
            action: "rformsendform",
            id: formId,
            data: JSON.stringify(formData),
            email: $form.find('input[type="email"]').first().val() || "",
            nonce: NONCE,
            page: window.location.href,
          };

          if (captchaToken) {
            dataSending.recaptchaToken = captchaToken;
          }

          // Kirim form.
          response = await sendingForm(dataSending);

          status = "success";

          // Tampilkan pesan sukses.
          $form.find(".success-submit").css("display", "block");

          // Reset hanya setelah submit berhasil.
          $form[0].reset();

          // Reset juga status validasi custom.
          $form.find('[aria-invalid="true"]').attr("aria-invalid", "false");

          // Perbarui UI file upload.
          $form.find('input[type="file"]').trigger("change");

          /**
           * EVENT: SUCCESS SEND
           * Hanya dipanggil ketika submit berhasil.
           */
          $form.trigger("rtmform_submit_success", [
            {
              ...eventData,
              response: response,
              data: formData,
            },
          ]);

          if (status === "success") {
            const redirectUrl = ($form.attr("data-redirect") || "").trim();

            if (redirectUrl) {
              try {
                const parsedRedirectUrl = new URL(redirectUrl);

                if (["http:", "https:"].includes(parsedRedirectUrl.protocol)) {
                  window.location.assign(parsedRedirectUrl.href);
                }
              } catch (redirectError) {
                // Ignore invalid redirect URL.
              }
            }
          }
        } catch (submitError) {
          status = "failed";
          error = submitError;

          /**
           * EVENT: FAILED SEND
           * Dipanggil ketika upload atau submit gagal.
           */
          $form.trigger("rtmform_submit_failed", [
            {
              ...eventData,
              error: error,
              message: error.message || "Terjadi kesalahan saat mengirim form.",
            },
          ]);

          window.alert(
            typeof error.message === "string"
              ? error.message
              : "Terjadi kesalahan saat mengirim form.",
          );
        } finally {
          // Pulihkan tombol submit.
          restoreButton($button, originalHTML);

          // Hapus status submitting.
          $form.removeData("rform-submitting");

          /**
           * EVENT: AFTER SEND
           * Selalu dipanggil setelah proses submit selesai.
           */
          $form.trigger("rtmform_after_submit", [
            {
              ...eventData,
              status: status,
              response: response,
              error: error,
              data: formData,
            },
          ]);
        }
      }

      /**
       * Event submit didelegasikan pada scope widget.
       * Namespace dan off() mencegah handler berulang.
       */
      $scope
        .off("click.rformSubmit", ".rform-button-submit")
        .on("click.rformSubmit", ".rform-button-submit", function (event) {
          event.preventDefault();

          handleSubmit($(this));
        });

      /**
       * Menutup pesan form.
       */
      $scope
        .off("click.rformClose", ".close-msg")
        .on("click.rformClose", ".close-msg", function (event) {
          event.preventDefault();

          $(this).closest(".msg").css("display", "none");
        });
    },
  );
});
