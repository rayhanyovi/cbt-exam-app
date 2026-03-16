var getUrl   = window.location;
var current  = location.pathname.split("/").slice(-1)[0].replace(/^\/|\/$/g, '');
var BASE_URL = getUrl .protocol + "//" + getUrl.host + "/" + getUrl.pathname.split('/')[1];