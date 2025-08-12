# Troubleshooting

## 401/Authentication errors

-   Verify credentials and reseller ID.
-   Check `authParamMap` matches required parameter names (e.g., `resellerID`, `apiKey`).

## 400/Validation errors

-   Double-check required parameters and their formats.
-   Some actions require specific capitalization or field names.

## Non-JSON responses

-   The SDK returns `{ status: 'unknown', raw: '...' }` for non-JSON. Confirm the API action and response format.

## Timeouts

-   Increase `timeout` in `Config` or investigate network connectivity.

## Rate limiting

-   The client retries on 429. If persistent, introduce backoff at the call-site or reduce frequency.
