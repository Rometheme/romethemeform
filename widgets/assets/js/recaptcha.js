jQuery(window).on("elementor/frontend/init", function () {
  elementorFrontend.hooks.addAction(
    "frontend/element_ready/rform-recaptcha.default",
    function ($scope, $) {
      const $form = $scope.closest("form");

      if (typeof grecaptcha !== "undefined") {
        const recaptchaV2Elements = $scope.find(".rform-recaptcha-v2");
        const recaptchaV3Elements = $scope.find(".rform-recaptcha-token");
        if (recaptchaV2Elements.length > 0) {
          recaptchaV2Elements.each(function () {
            const $el = $(this);
            const siteKey = $el.data("sitekey");
            const theme = $el.data("theme") ?? "light";
            let verificationDone = false;
            const thisEl = this;
            let widgetId;
            grecaptcha.ready(function () {
              widgetId = grecaptcha.render(thisEl, {
                sitekey: siteKey,
                theme: theme,
                callback: function () {
                  verificationDone = true;
                  $scope
                    .find(".rform-recaptcha-wrapper")
                    .removeAttr("aria-invalid");
                },
                "expired-callback": function () {
                  if (widgetId !== undefined) {
                    grecaptcha.reset(widgetId);
                  } else {
                    grecaptcha.reset();
                  }
                  verificationDone = false;
                  $scope
                    .find(".rform-recaptcha-wrapper")
                    .attr("aria-invalid", "true");
                },
              });
              $el.data("recaptcha-widget-id", widgetId);
            });
            const submitBtn = $form.find("button.rform-button-submit")[0];
            if (submitBtn) {
              submitBtn.addEventListener("click", function () {
                if (!verificationDone) {
                  $scope
                    .find(".rform-recaptcha-wrapper")
                    .attr("aria-invalid", "true");
                } else {
                  $scope
                    .find(".rform-recaptcha-wrapper")
                    .removeAttr("aria-invalid");
                }
              });
            }
          });
        } else if (recaptchaV3Elements.length > 0) {
          recaptchaV3Elements.each(function () {
            const $el = $(this);
            const siteKey = $el.data("sitekey");
            grecaptcha.ready(function () {
              grecaptcha
                .execute(siteKey, { action: "submit" })
                .then(function (token) {
                  $el.val(token);
                });
            });
          });
        }
      }
    },
  );
});

function generateRecaptchaToken(action = "submit", siteKey) {
  return new Promise((resolve, reject) => {
    grecaptcha.ready(function () {
      grecaptcha.execute(siteKey, { action }).then(resolve).catch(reject);
    });
  });
}
