import 'package:flutter/material.dart';

import '../../core/api_client.dart';
import '../../core/app_colors.dart';
import '../../core/app_strings.dart';
import '../../core/auth_session.dart';
import '../../core/store_sync.dart';
import 'register_screen.dart';
import 'forgot_password_screen.dart';

/// Sign-in screen — credential login with optional 2FA OTP.
class LoginScreen extends StatefulWidget {
  const LoginScreen({super.key});

  @override
  State<LoginScreen> createState() => _LoginScreenState();
}

class _LoginScreenState extends State<LoginScreen> {
  final TextEditingController _credential = TextEditingController();
  final TextEditingController _password = TextEditingController();
  final TextEditingController _otp = TextEditingController();
  bool _obscure = true;
  bool _loading = false;
  bool _otpLoading = false;
  String? _error;
  String? _otpError;
  bool _twoFactor = false;
  String _pendingId = '';
  String _sentTo = '';

  @override
  void dispose() {
    _credential.dispose();
    _password.dispose();
    _otp.dispose();
    super.dispose();
  }

  void _finish() {
    Navigator.of(context).pop();
  }

  Future<void> _login() async {
    final cred = _credential.text.trim();
    final pass = _password.text;
    if (cred.isEmpty || pass.isEmpty) {
      setState(() => _error = context.tr('login_error'));
      return;
    }
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final data = await ApiClient.login(cred, pass);
      if (!mounted) return;
      if (data['two_factor_required'] == true) {
        setState(() {
          _twoFactor = true;
          _pendingId = (data['pending_id'] as String?) ?? '';
          _sentTo = (data['sent_to'] as String?) ?? '';
          _loading = false;
        });
      } else if (data['success'] == true) {
        await AuthSession.save(
          (data['token'] as String?) ?? '',
          ((data['user'] as Map?) ?? const {}).cast<String, dynamic>(),
        );
        // Carry the guest cart & wishlist over, then hook up push.
        await StoreSync.afterAuth();
        if (!mounted) return;
        _finish();
      } else {
        setState(() {
          _loading = false;
          _error = (data['message'] as String?) ?? context.tr('login_error');
        });
      }
    } catch (_) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _error = context.tr('login_error');
      });
    }
  }

  Future<void> _verifyOtp() async {
    final code = _otp.text.trim();
    if (code.isEmpty) return;
    setState(() {
      _otpLoading = true;
      _otpError = null;
    });
    try {
      final data = await ApiClient.verify2fa(_pendingId, code);
      if (!mounted) return;
      if (data['success'] == true) {
        await AuthSession.save(
          (data['token'] as String?) ?? '',
          ((data['user'] as Map?) ?? const {}).cast<String, dynamic>(),
        );
        // Carry the guest cart & wishlist over, then hook up push.
        await StoreSync.afterAuth();
        if (!mounted) return;
        _finish();
      } else {
        setState(() {
          _otpLoading = false;
          _otpError = (data['message'] as String?) ?? context.tr('otp_error');
        });
      }
    } catch (_) {
      if (!mounted) return;
      setState(() {
        _otpLoading = false;
        _otpError = context.tr('otp_error');
      });
    }
  }

  Future<void> _resendOtp() async {
    try {
      await ApiClient.resend2fa(_pendingId);
    } catch (_) {}
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      backgroundColor: AppColors.scaffold,
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.fromLTRB(20, 8, 20, 28),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              Align(
                alignment: AlignmentDirectional.centerStart,
                child: IconButton(
                  onPressed: () => Navigator.of(context).maybePop(),
                  tooltip: MaterialLocalizations.of(context).backButtonTooltip,
                  icon: const Icon(
                    Icons.arrow_back_rounded,
                    color: AppColors.brand700,
                  ),
                ),
              ),
              const SizedBox(height: 6),
              Center(
                child: Image.asset(
                  'assets/images/logo_dark.png',
                  height: 42,
                  fit: BoxFit.contain,
                  filterQuality: FilterQuality.high,
                ),
              ),
              const SizedBox(height: 26),
              Text(
                context.tr(_twoFactor ? 'otp_title' : 'login_title'),
                textAlign: TextAlign.center,
                style: const TextStyle(
                  fontSize: 22,
                  fontWeight: FontWeight.w800,
                  color: AppColors.brand700,
                ),
              ),
              const SizedBox(height: 6),
              Text(
                _twoFactor
                    ? '${context.tr('otp_subtitle')} $_sentTo'
                    : context.tr('login_subtitle'),
                textAlign: TextAlign.center,
                style: const TextStyle(
                  fontSize: 13,
                  color: AppColors.textMuted,
                ),
              ),
              const SizedBox(height: 22),
              Container(
                padding: const EdgeInsets.all(18),
                decoration: BoxDecoration(
                  color: AppColors.surface,
                  borderRadius: BorderRadius.circular(14),
                  border: Border.all(color: AppColors.border),
                ),
                child: _twoFactor ? _buildOtpForm() : _buildCredentialForm(),
              ),
              if (!_twoFactor) ...[
                const SizedBox(height: 20),
                Row(
                  mainAxisAlignment: MainAxisAlignment.center,
                  children: [
                    Text(
                      context.tr('login_no_account'),
                      style: const TextStyle(
                        fontSize: 13,
                        color: AppColors.textMuted,
                      ),
                    ),
                    const SizedBox(width: 4),
                    GestureDetector(
                      onTap: () {
                        Navigator.of(context).pop();
                        Navigator.of(context).push(
                          MaterialPageRoute<void>(
                            builder: (_) => const RegisterScreen(),
                          ),
                        );
                      },
                      child: Text(
                        context.tr('login_sign_up'),
                        style: const TextStyle(
                          fontSize: 13,
                          fontWeight: FontWeight.w800,
                          color: AppColors.brand700,
                        ),
                      ),
                    ),
                  ],
                ),
              ],
              const SizedBox(height: 26),
              Row(
                mainAxisAlignment: MainAxisAlignment.center,
                children: [
                  const Icon(
                    Icons.lock_outline_rounded,
                    size: 13,
                    color: AppColors.textFaint,
                  ),
                  const SizedBox(width: 6),
                  Flexible(
                    child: Text(
                      context.tr('login_secure'),
                      textAlign: TextAlign.center,
                      style: const TextStyle(
                        fontSize: 11.5,
                        color: AppColors.textFaint,
                      ),
                    ),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildCredentialForm() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        _FieldLabel(text: context.tr('login_credential')),
        const SizedBox(height: 6),
        TextField(
          controller: _credential,
          keyboardType: TextInputType.emailAddress,
          textInputAction: TextInputAction.next,
          style: const TextStyle(fontSize: 14, color: AppColors.textPrimary),
          decoration: _inputDecoration(
            hint: context.tr('login_credential_placeholder'),
            icon: Icons.person_outline_rounded,
          ),
        ),
        const SizedBox(height: 16),
        _FieldLabel(text: context.tr('login_password')),
        const SizedBox(height: 6),
        TextField(
          controller: _password,
          obscureText: _obscure,
          textInputAction: TextInputAction.done,
          onSubmitted: (_) => _login(),
          style: const TextStyle(fontSize: 14, color: AppColors.textPrimary),
          decoration: _inputDecoration(
            hint: context.tr('login_password_placeholder'),
            icon: Icons.lock_outline_rounded,
          ).copyWith(
            suffixIcon: IconButton(
              onPressed: () => setState(() => _obscure = !_obscure),
              splashRadius: 20,
              icon: Icon(
                _obscure
                    ? Icons.visibility_outlined
                    : Icons.visibility_off_outlined,
                size: 19,
                color: AppColors.textMuted,
              ),
            ),
          ),
        ),
        const SizedBox(height: 10),
        Align(
          alignment: AlignmentDirectional.centerEnd,
          child: GestureDetector(
            onTap: () => Navigator.of(context).push(
              MaterialPageRoute<void>(
                builder: (_) => const ForgotPasswordScreen(),
              ),
            ),
            child: Text(
              context.tr('login_forgot'),
              style: const TextStyle(
                fontSize: 12,
                fontWeight: FontWeight.w700,
                color: AppColors.brand700,
              ),
            ),
          ),
        ),
        if (_error != null) ...[
          const SizedBox(height: 10),
          Text(
            _error!,
            style: const TextStyle(fontSize: 12, color: AppColors.danger),
          ),
        ],
        const SizedBox(height: 16),
        SizedBox(
          height: 48,
          child: FilledButton(
            onPressed: _loading ? null : _login,
            style: FilledButton.styleFrom(
              backgroundColor: AppColors.brand700,
              foregroundColor: Colors.white,
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(10),
              ),
              textStyle: const TextStyle(
                fontSize: 14.5,
                fontWeight: FontWeight.w700,
              ),
            ),
            child: _loading
                ? const SizedBox(
                    width: 20,
                    height: 20,
                    child: CircularProgressIndicator(
                      strokeWidth: 2,
                      color: Colors.white,
                    ),
                  )
                : Text(context.tr('login_btn')),
          ),
        ),
      ],
    );
  }

  Widget _buildOtpForm() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        TextField(
          controller: _otp,
          keyboardType: TextInputType.number,
          textInputAction: TextInputAction.done,
          onSubmitted: (_) => _verifyOtp(),
          maxLength: 6,
          textAlign: TextAlign.center,
          style: const TextStyle(
            fontSize: 20,
            letterSpacing: 8,
            fontWeight: FontWeight.w700,
            color: AppColors.textPrimary,
          ),
          decoration: InputDecoration(
            hintText: context.tr('otp_placeholder'),
            hintStyle: const TextStyle(
              fontSize: 18,
              letterSpacing: 8,
              color: AppColors.textFaint,
            ),
            counterText: '',
            filled: true,
            fillColor: AppColors.background,
            contentPadding: const EdgeInsets.symmetric(vertical: 14),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(10),
              borderSide: const BorderSide(color: AppColors.border),
            ),
            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(10),
              borderSide: const BorderSide(color: AppColors.brand700, width: 1.6),
            ),
          ),
        ),
        if (_otpError != null) ...[
          const SizedBox(height: 10),
          Text(
            _otpError!,
            textAlign: TextAlign.center,
            style: const TextStyle(fontSize: 12, color: AppColors.danger),
          ),
        ],
        const SizedBox(height: 16),
        SizedBox(
          height: 48,
          child: FilledButton(
            onPressed: _otpLoading ? null : _verifyOtp,
            style: FilledButton.styleFrom(
              backgroundColor: AppColors.brand700,
              foregroundColor: Colors.white,
              shape: RoundedRectangleBorder(
                borderRadius: BorderRadius.circular(10),
              ),
              textStyle: const TextStyle(
                fontSize: 14.5,
                fontWeight: FontWeight.w700,
              ),
            ),
            child: _otpLoading
                ? const SizedBox(
                    width: 20,
                    height: 20,
                    child: CircularProgressIndicator(
                      strokeWidth: 2,
                      color: Colors.white,
                    ),
                  )
                : Text(context.tr('otp_verify')),
          ),
        ),
        const SizedBox(height: 6),
        TextButton(
          onPressed: _resendOtp,
          style: TextButton.styleFrom(foregroundColor: AppColors.brand700),
          child: Text(context.tr('otp_resend')),
        ),
      ],
    );
  }
}

class _FieldLabel extends StatelessWidget {
  const _FieldLabel({required this.text});

  final String text;

  @override
  Widget build(BuildContext context) {
    return Align(
      alignment: AlignmentDirectional.centerStart,
      child: Text(
        text,
        style: const TextStyle(
          fontSize: 12,
          fontWeight: FontWeight.w700,
          color: AppColors.brand700,
        ),
      ),
    );
  }
}

InputDecoration _inputDecoration({required String hint, required IconData icon}) {
  return InputDecoration(
    hintText: hint,
    hintStyle: const TextStyle(fontSize: 13, color: AppColors.textFaint),
    prefixIcon: Icon(icon, size: 20, color: AppColors.textMuted),
    filled: true,
    fillColor: AppColors.background,
    isDense: true,
    contentPadding: const EdgeInsets.symmetric(vertical: 14, horizontal: 12),
    enabledBorder: OutlineInputBorder(
      borderRadius: BorderRadius.circular(10),
      borderSide: const BorderSide(color: AppColors.border),
    ),
    focusedBorder: OutlineInputBorder(
      borderRadius: BorderRadius.circular(10),
      borderSide: const BorderSide(color: AppColors.brand700, width: 1.6),
    ),
  );
}
