import 'package:flutter/material.dart';

import '../../core/api_client.dart';
import '../../core/app_colors.dart';
import '../../core/app_strings.dart';
import '../../core/auth_session.dart';
import '../../core/store_sync.dart';

/// Sign-up screen — account + profile + phone OTP verification.
class RegisterScreen extends StatefulWidget {
  const RegisterScreen({super.key});

  @override
  State<RegisterScreen> createState() => _RegisterScreenState();
}

class _RegisterScreenState extends State<RegisterScreen> {
  final TextEditingController _phone = TextEditingController();
  final TextEditingController _password = TextEditingController();
  final TextEditingController _confirm = TextEditingController();
  final TextEditingController _name = TextEditingController();
  final TextEditingController _email = TextEditingController();
  final TextEditingController _otp = TextEditingController();

  int _step = 1;
  bool _obscurePassword = true;
  bool _obscureConfirm = true;
  bool _loading = false;
  String? _error;
  bool _otpLoading = false;
  String? _otpError;
  String _sentTo = '';
  String _devOtp = '';

  @override
  void dispose() {
    _phone.dispose();
    _password.dispose();
    _confirm.dispose();
    _name.dispose();
    _email.dispose();
    _otp.dispose();
    super.dispose();
  }

  void _finish() {
    Navigator.of(context).pop();
  }

  void _continue() {
    if (_phone.text.trim().isEmpty ||
        _password.text.length < 6 ||
        _password.text != _confirm.text) {
      setState(() => _error = context.tr('login_error'));
      return;
    }
    setState(() {
      _step = 2;
      _error = null;
    });
  }

  Future<void> _register() async {
    setState(() {
      _loading = true;
      _error = null;
    });
    try {
      final data = await ApiClient.register(
        phone: _phone.text.trim(),
        password: _password.text,
        name: _name.text.trim().isEmpty ? null : _name.text.trim(),
        email: _email.text.trim().isEmpty ? null : _email.text.trim(),
      );
      if (!mounted) return;
      if (data['success'] == true) {
        await AuthSession.save(
          (data['token'] as String?) ?? '',
          ((data['user'] as Map?) ?? const {}).cast<String, dynamic>(),
        );
        // Carry the guest cart & wishlist over, then hook up push.
        await StoreSync.afterAuth();
        if (!mounted) return;
        setState(() {
          _loading = false;
          _step = 3;
        });
        await _sendOtp();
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

  Future<void> _sendOtp() async {
    setState(() {
      _otpLoading = true;
      _otpError = null;
    });
    try {
      final data = await ApiClient.sendPhoneOtp();
      if (!mounted) return;
      setState(() {
        _otpLoading = false;
        if (data['success'] == true) {
          _sentTo = (data['phone'] as String?) ?? AuthSession.phone ?? '';
          _devOtp = (data['dev_otp'] as String?) ?? '';
        } else {
          _otpError = (data['message'] as String?) ?? context.tr('otp_error');
        }
      });
    } catch (_) {
      if (!mounted) return;
      setState(() {
        _otpLoading = false;
        _otpError = context.tr('otp_error');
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
      final data = await ApiClient.confirmPhoneOtp(code);
      if (!mounted) return;
      if (data['success'] == true) {
        AuthSession.updateUser(
          ((data['user'] as Map?) ?? const {}).cast<String, dynamic>(),
        );
        setState(() {
          _otpLoading = false;
          _step = 4;
        });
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

  void _skip() => setState(() => _step = 4);

  @override
  Widget build(BuildContext context) {
    final bool isDone = _step == 4;
    final String title = isDone
        ? context.tr('register_success_title')
        : context.tr('register_title');
    final String subtitle = isDone
        ? context.tr('register_success_msg')
        : context.tr('register_subtitle');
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
                title,
                textAlign: TextAlign.center,
                style: const TextStyle(
                  fontSize: 22,
                  fontWeight: FontWeight.w800,
                  color: AppColors.brand700,
                ),
              ),
              const SizedBox(height: 6),
              Text(
                subtitle,
                textAlign: TextAlign.center,
                style: const TextStyle(fontSize: 13, color: AppColors.textMuted),
              ),
              const SizedBox(height: 12),
              if (!isDone) ...[
                Center(
                  child: Container(
                    padding: const EdgeInsets.symmetric(
                      horizontal: 14,
                      vertical: 5,
                    ),
                    decoration: BoxDecoration(
                      color: AppColors.brand50,
                      borderRadius: BorderRadius.circular(20),
                    ),
                    child: Text(
                      context.tr(_stepLabel()),
                      style: const TextStyle(
                        fontSize: 11.5,
                        fontWeight: FontWeight.w700,
                        color: AppColors.brand700,
                      ),
                    ),
                  ),
                ),
                const SizedBox(height: 18),
                Container(
                  padding: const EdgeInsets.all(18),
                  decoration: BoxDecoration(
                    color: AppColors.surface,
                    borderRadius: BorderRadius.circular(14),
                    border: Border.all(color: AppColors.border),
                  ),
                  child: _buildStep(),
                ),
              ],
            ],
          ),
        ),
      ),
    );
  }

  String _stepLabel() {
    switch (_step) {
      case 1:
        return 'register_step_account';
      case 2:
        return 'register_step_profile';
      default:
        return 'phone_verify_title';
    }
  }

  Widget _buildStep() {
    switch (_step) {
      case 1:
        return _buildAccountStep();
      case 2:
        return _buildProfileStep();
      case 3:
        return _buildOtpStep();
      default:
        return _buildSuccess();
    }
  }

  Widget _buildAccountStep() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        _FieldLabel(text: context.tr('register_phone')),
        const SizedBox(height: 6),
        Container(
          decoration: BoxDecoration(
            color: AppColors.background,
            borderRadius: BorderRadius.circular(10),
            border: Border.all(color: AppColors.border),
          ),
          child: Row(
            children: [
              Container(
                padding: const EdgeInsets.symmetric(
                  horizontal: 12,
                  vertical: 13,
                ),
                decoration: const BoxDecoration(
                  border: Border(right: BorderSide(color: AppColors.border)),
                ),
                child: const Text(
                  '+966',
                  style: TextStyle(
                    fontSize: 14,
                    fontWeight: FontWeight.w700,
                    color: AppColors.brand700,
                  ),
                ),
              ),
              Expanded(
                child: TextField(
                  controller: _phone,
                  keyboardType: TextInputType.number,
                  textInputAction: TextInputAction.next,
                  style: const TextStyle(
                    fontSize: 14,
                    color: AppColors.textPrimary,
                  ),
                  decoration: const InputDecoration(
                    hintText: '5xxxxxxxx',
                    hintStyle: TextStyle(
                      fontSize: 13,
                      color: AppColors.textFaint,
                    ),
                    border: InputBorder.none,
                    isDense: true,
                    contentPadding: EdgeInsets.symmetric(
                      horizontal: 12,
                      vertical: 14,
                    ),
                  ),
                ),
              ),
            ],
          ),
        ),
        const SizedBox(height: 16),
        _FieldLabel(text: context.tr('register_password')),
        const SizedBox(height: 6),
        TextField(
          controller: _password,
          obscureText: _obscurePassword,
          textInputAction: TextInputAction.next,
          style: const TextStyle(fontSize: 14, color: AppColors.textPrimary),
          decoration: _inputDecoration(
            hint: context.tr('register_password_placeholder'),
            icon: Icons.lock_outline_rounded,
          ).copyWith(
            suffixIcon: IconButton(
              onPressed: () =>
                  setState(() => _obscurePassword = !_obscurePassword),
              splashRadius: 20,
              icon: Icon(
                _obscurePassword
                    ? Icons.visibility_outlined
                    : Icons.visibility_off_outlined,
                size: 19,
                color: AppColors.textMuted,
              ),
            ),
          ),
        ),
        const SizedBox(height: 16),
        _FieldLabel(text: context.tr('register_password_confirm')),
        const SizedBox(height: 6),
        TextField(
          controller: _confirm,
          obscureText: _obscureConfirm,
          textInputAction: TextInputAction.done,
          style: const TextStyle(fontSize: 14, color: AppColors.textPrimary),
          decoration: _inputDecoration(
            hint: context.tr('register_password_confirm_placeholder'),
            icon: Icons.lock_outline_rounded,
          ).copyWith(
            suffixIcon: IconButton(
              onPressed: () =>
                  setState(() => _obscureConfirm = !_obscureConfirm),
              splashRadius: 20,
              icon: Icon(
                _obscureConfirm
                    ? Icons.visibility_outlined
                    : Icons.visibility_off_outlined,
                size: 19,
                color: AppColors.textMuted,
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
        const SizedBox(height: 18),
        SizedBox(
          height: 48,
          child: FilledButton(
            onPressed: _continue,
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
            child: Text(context.tr('register_continue')),
          ),
        ),
      ],
    );
  }

  Widget _buildProfileStep() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        _FieldLabel(text: context.tr('register_full_name')),
        const SizedBox(height: 6),
        TextField(
          controller: _name,
          textInputAction: TextInputAction.next,
          style: const TextStyle(fontSize: 14, color: AppColors.textPrimary),
          decoration: _inputDecoration(
            hint: context.tr('register_full_name_placeholder'),
            icon: Icons.person_outline_rounded,
          ),
        ),
        const SizedBox(height: 16),
        _FieldLabel(text: context.tr('register_email')),
        const SizedBox(height: 6),
        TextField(
          controller: _email,
          keyboardType: TextInputType.emailAddress,
          textInputAction: TextInputAction.done,
          style: const TextStyle(fontSize: 14, color: AppColors.textPrimary),
          decoration: _inputDecoration(
            hint: context.tr('register_email_placeholder'),
            icon: Icons.mail_outline_rounded,
          ),
        ),
        if (_error != null) ...[
          const SizedBox(height: 10),
          Text(
            _error!,
            style: const TextStyle(fontSize: 12, color: AppColors.danger),
          ),
        ],
        const SizedBox(height: 18),
        Row(
          children: [
            Expanded(
              child: SizedBox(
                height: 48,
                child: FilledButton(
                  onPressed: _loading ? null : _register,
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
                      : Text(context.tr('register_btn')),
                ),
              ),
            ),
            const SizedBox(width: 10),
            SizedBox(
              height: 48,
              child: OutlinedButton(
                onPressed: _loading ? null : _register,
                style: OutlinedButton.styleFrom(
                  foregroundColor: AppColors.textMuted,
                  side: const BorderSide(color: AppColors.border),
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.circular(10),
                  ),
                  textStyle: const TextStyle(
                    fontSize: 13.5,
                    fontWeight: FontWeight.w700,
                  ),
                ),
                child: Text(context.tr('register_skip')),
              ),
            ),
          ],
        ),
      ],
    );
  }

  Widget _buildOtpStep() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        if (_sentTo.isNotEmpty) ...[
          Text(
            '${context.tr('phone_verify_subtitle')} $_sentTo',
            style: const TextStyle(fontSize: 12.5, color: AppColors.textMuted),
          ),
          const SizedBox(height: 12),
        ],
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
        if (_devOtp.isNotEmpty) ...[
          const SizedBox(height: 8),
          Text(
            'Dev code: $_devOtp',
            textAlign: TextAlign.center,
            style: const TextStyle(
              fontSize: 12,
              fontWeight: FontWeight.w700,
              color: AppColors.accentDark,
            ),
          ),
        ],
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
        Row(
          mainAxisAlignment: MainAxisAlignment.center,
          children: [
            TextButton(
              onPressed: _otpLoading ? null : _sendOtp,
              style: TextButton.styleFrom(foregroundColor: AppColors.brand700),
              child: Text(context.tr('otp_resend')),
            ),
            TextButton(
              onPressed: _skip,
              style: TextButton.styleFrom(foregroundColor: AppColors.textMuted),
              child: Text(context.tr('skip')),
            ),
          ],
        ),
      ],
    );
  }

  Widget _buildSuccess() {
    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        Container(
          width: 72,
          height: 72,
          decoration: const BoxDecoration(
            color: AppColors.successSoft,
            shape: BoxShape.circle,
          ),
          child: const Icon(
            Icons.check_rounded,
            size: 34,
            color: AppColors.brand700,
          ),
        ),
        const SizedBox(height: 20),
        SizedBox(
          height: 48,
          child: FilledButton(
            onPressed: _finish,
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
            child: Text(context.tr('register_go_shop')),
          ),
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
