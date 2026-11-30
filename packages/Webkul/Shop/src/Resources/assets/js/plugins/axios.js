/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */
import axios from "axios";
window.axios = axios;
window.axios.defaults.headers.common["X-Requested-With"] = "XMLHttpRequest";

/*
 * Jemla: a request that stalls on a weak connection (slow 4G) used to
 * hang forever — no timeout at all — so the homepage product sections
 * stayed on their skeleton loaders and never resolved. 15s is enough
 * for a cold listing request on shared hosting (~1-3s live) while still
 * bounding a stalled one; the grid/carousel components retry twice
 * after a timeout and then offer a manual retry.
 */
window.axios.defaults.timeout = 15000;

export default {
    install(app) {
        app.config.globalProperties.$axios = axios;
    },
};
