
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footerLogo">
                        <img src="assets/images/logo.png" alt="Logo">
                    </div>
                    <p>Leading provider of Odoo and Salesforce implementation services, empowering businesses worldwide.
                    </p>
                    <div class="social-links">
                        <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Salesforce</h4>
                    <ul>
                        <li><a href="salesforce-services.html">Services</a></li>
                        <li><a href="salesforce-solutions.html">Solutions</a></li>
                        <li><a href="salesforce-case-studies.html">Case Studies</a></li>
                        <li><a href="salesforce-resources.html">Resources</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Odoo</h4>
                    <ul>
                        <li><a href="odoo-services.html">Services</a></li>
                        <li><a href="odoo-solutions.html">Solutions</a></li>
                        <li><a href="odoo-case-studies.html">Case Studies</a></li>
                        <li><a href="odoo-resources.html">Resources</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>AI/ML</h4>
                    <ul>
                        <li><a href="ai.html#genai">Gen AI Services</a></li>
                        <li><a href="ai.html#ml">Machine Learning</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Bussus</h4>
                    <ul>
                        <li><a href="bussus-crm.html">Bussus CRM</a></li>
                        <li><a href="bussus-sfa.html">Bussus SFA</a></li>
                        <li><a href="bussus-estate.html">Bussus Estate</a></li>
                        <li><a href="bussus-go.html">Bussus GO</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="industries.html">Industries</a></li>
                        <!-- <li><a href="products.html">Products</a></li> -->
                        <li><a href="blog.html">Blog</a></li>
                        <li><a href="contact.html">Contact Us</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Symake. All rights reserved.</p>
                <div class="footer-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>
 <script>
        lucide.createIcons();
    </script>
    
  <script>
    document.addEventListener("DOMContentLoaded", () => {
      const counters = document.querySelectorAll(".metricItem strong");
      let hasAnimated = false;

      const animateCounter = (el) => {
        const target = parseFloat(el.dataset.count);
        const isDecimal = target % 1 !== 0;
        const duration = 1500;
        const startTime = performance.now();

        const update = (currentTime) => {
          const progress = Math.min((currentTime - startTime) / duration, 1);
          const value = progress * target;

          el.textContent = isDecimal
            ? value.toFixed(1)
            : Math.floor(value);

          if (progress < 1) {
            requestAnimationFrame(update);
          } else {
            el.textContent = target;
          }
        };

        requestAnimationFrame(update);
      };

      const caseObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting && !hasAnimated) {
              counters.forEach((counter) => animateCounter(counter));
              hasAnimated = true;
              caseObserver.disconnect();
            }
          });
        },
        { threshold: 0.4 }
      );

      caseObserver.observe(document.querySelector("#cases"));
    });
  </script>
   <script>
        lucide.createIcons();
    </script>

     <script>
    const counters = document.querySelectorAll(".kpi-value");
    let animated = false;

    const animateCounters = () => {
      if (animated) return;
      animated = true;

      counters.forEach(counter => {
        let finalValue = +counter.dataset.value;
        let count = 0;
        let speed = 20; // lower = faster

        let update = () => {
          if (count < finalValue) {
            count++;
            counter.textContent = count + "%";
            setTimeout(update, speed);
          } else {
            counter.textContent = finalValue + "%";
          }
        };

        update();
      });
    };

    const kpiObserver = new IntersectionObserver(entries => {
      if (entries[0].isIntersecting) {
        animateCounters();
      }
    }, { threshold: 0.4 });

    kpiObserver.observe(document.querySelector(".kpi-outcomes"));
  </script>
<script>
    document.addEventListener("DOMContentLoaded", () => {
      const counters = document.querySelectorAll(".metricItem strong");
      let hasAnimated = false;

      const animateCounter = (el) => {
        const target = parseFloat(el.dataset.count);
        const isDecimal = target % 1 !== 0;
        const duration = 1500;
        const startTime = performance.now();

        const update = (currentTime) => {
          const progress = Math.min((currentTime - startTime) / duration, 1);
          const value = progress * target;

          el.textContent = isDecimal
            ? value.toFixed(1)
            : Math.floor(value);

          if (progress < 1) {
            requestAnimationFrame(update);
          } else {
            el.textContent = target;
          }
        };

        requestAnimationFrame(update);
      };

      const caseObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting && !hasAnimated) {
              counters.forEach((counter) => animateCounter(counter));
              hasAnimated = true;
              caseObserver.disconnect();
            }
          });
        },
        { threshold: 0.4 }
      );

      caseObserver.observe(document.querySelector("#cases"));
    });
  </script>
 <script>
        const counters = document.querySelectorAll("[data-count]");

        const industryObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const el = entry.target;
                    const finalValue = parseInt(el.getAttribute("data-count"));
                    let start = 0;
                    const step = Math.ceil(finalValue / 50);

                    const counter = setInterval(() => {
                        start += step;
                        if (start >= finalValue) {
                            start = finalValue;
                            clearInterval(counter);
                        }
                        el.textContent = start + (el.textContent.includes('+') ? '+' : el.textContent.includes('%') ? '%' : '');
                    }, 30);
                }
            });
        });

        counters.forEach(c => industryObserver.observe(c));
    </script>

    <script src="script.js"></script>
</body>

</html>