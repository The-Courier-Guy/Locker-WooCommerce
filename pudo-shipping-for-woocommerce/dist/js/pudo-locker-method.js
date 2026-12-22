/**
 * Decides whether a checkout shipping method belongs to TCG Locker and needs a locker selected.
 *
 * Loaded before pudo.js in the browser (as window.PudoLockerMethod) and required
 * directly by the unit tests in tests/js.
 *
 * Copyright: © 2026 The Courier Guy
 */
(function (root, factory) {
  const api = factory()

  if (typeof module === 'object' && module.exports) {
    module.exports = api
  } else {
    root.PudoLockerMethod = api
  }
})(typeof self !== 'undefined' ? self : this, function () {
  function normalise(shippingMethod) {
    return String(shippingMethod || '').trim().toLowerCase()
  }

  /**
   * TCG Locker rate ids are either "pickup_dropoff:<code>:<instance>:<type>" or
   * "<type>-pudo". Other plugins, such as The Courier Guy, also put L2L and D2L
   * service codes in their rate ids, so only these shapes count as TCG Locker.
   *
   * @param {string} shippingMethod Shipping method radio value.
   * @return {boolean} True when the rate comes from this plugin.
   */
  function isTcgLockerMethod(shippingMethod) {
    const method = normalise(shippingMethod)

    return method.startsWith('pickup_dropoff:') || /^(l2l|d2l|l2d|d2d)-pudo/.test(method)
  }

  /**
   * @param {string} shippingMethod Shipping method radio value, e.g. "l2l-pudo".
   * @return {boolean} True when the locker selection modal should open.
   */
  function requiresLockerSelection(shippingMethod) {
    const method = normalise(shippingMethod)

    return isTcgLockerMethod(method) && (method.includes('l2l') || method.includes('d2l'))
  }

  return { isTcgLockerMethod, requiresLockerSelection }
})
