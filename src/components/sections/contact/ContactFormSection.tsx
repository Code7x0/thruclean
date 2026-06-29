"use client";

import { useState, type FormEvent } from "react";
import Image from "next/image";
import { SubmitButton } from "@/components/ui/Button";
import { Container } from "@/components/ui/Container";
import { contactImages } from "@/lib/assets";
import { CONTACT_PAGE } from "@/lib/constants/contact-page";
import { CONTACT_DESKTOP_CONTENT_CLASS } from "@/lib/constants/contact-layout";
import { cn } from "@/lib/utils";

const inputClass =
  "motion-input font-body w-full rounded-[11px] bg-white px-4 text-base text-black placeholder:text-[#3c3c3c]/90 min-h-[48px] sm:min-h-[52px] sm:px-5 md:min-h-[56px] lg:min-h-[60px] lg:px-6 lg:text-lg 2xl:min-h-[75px] 2xl:text-2xl hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-navy/20";

type FormState = {
  firstName: string;
  lastName: string;
  email: string;
  phone: string;
};

const initialState: FormState = {
  firstName: "",
  lastName: "",
  email: "",
  phone: "",
};

export function ContactFormSection() {
  const [form, setForm] = useState<FormState>(initialState);
  const [status, setStatus] = useState<"idle" | "loading" | "success" | "error">("idle");
  const [fieldErrors, setFieldErrors] = useState<Partial<Record<keyof FormState, string>>>({});

  function validate(values: FormState) {
    const errors: Partial<Record<keyof FormState, string>> = {};
    if (!values.firstName.trim()) errors.firstName = "First name is required";
    if (!values.lastName.trim()) errors.lastName = "Last name is required";
    if (!values.email.trim()) {
      errors.email = "Email is required";
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(values.email)) {
      errors.email = "Enter a valid email address";
    }
    if (!values.phone.trim()) {
      errors.phone = "Phone number is required";
    } else if (!/^[\d\s().+-]{7,}$/.test(values.phone)) {
      errors.phone = "Enter a valid phone number";
    }
    return errors;
  }

  async function handleSubmit(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const errors = validate(form);
    setFieldErrors(errors);
    if (Object.keys(errors).length > 0) return;

    setStatus("loading");
    await new Promise((resolve) => setTimeout(resolve, 900));
    setStatus("success");
    setForm(initialState);
  }

  function handleChange(field: keyof FormState, value: string) {
    setForm((prev) => ({ ...prev, [field]: value }));
    if (fieldErrors[field]) {
      setFieldErrors((prev) => {
        const next = { ...prev };
        delete next[field];
        return next;
      });
    }
    if (status === "success") setStatus("idle");
  }

  const { fields } = CONTACT_PAGE.form;

  return (
    <section id="quote-form" className="bg-white pb-12 sm:pb-14 md:pb-16 lg:pb-20">
      <Container className={CONTACT_DESKTOP_CONTENT_CLASS}>
        <div className="relative mx-auto w-full overflow-hidden rounded-[24px] sm:rounded-[28px] lg:rounded-[32px] 2xl:rounded-[60px]">
          <Image
            src={contactImages.formCardBg}
            alt=""
            aria-hidden
            fill
            className="object-fill"
            sizes="(max-width: 1024px) 100vw, 1500px"
          />

          <div className="relative px-5 py-10 sm:px-7 sm:py-11 md:px-8 md:py-12 lg:px-10 lg:py-14 xl:px-12 2xl:px-14 2xl:py-16">
            <h2 className="font-display mx-auto max-w-full text-center text-[clamp(1.25rem,2.2vw,1.75rem)] leading-[1.35] text-black sm:text-[1.375rem] lg:text-[1.625rem] xl:text-[1.75rem] 2xl:text-[2rem] 2xl:leading-[1.3]">
              {CONTACT_PAGE.form.heading}
            </h2>

            {status === "success" ? (
              <p
                role="status"
                className="motion-success font-body mt-6 rounded-[11px] bg-white px-4 py-4 text-base leading-relaxed text-navy sm:mt-7 sm:px-5 sm:text-lg"
              >
                {CONTACT_PAGE.form.successMessage}
              </p>
            ) : (
              <form onSubmit={handleSubmit} className="mt-7 sm:mt-8 lg:mt-10 2xl:mt-12" noValidate>
                <div className="grid grid-cols-1 gap-4 sm:gap-5 md:grid-cols-2 md:gap-x-5 md:gap-y-5 lg:gap-x-6 lg:gap-y-6 2xl:gap-x-8 2xl:gap-y-[50px]">
                  {(["firstName", "lastName", "email", "phone"] as const).map((field) => {
                    const config = fields[field];
                    return (
                      <div key={field}>
                        <label htmlFor={field} className="sr-only">
                          {config.label}
                        </label>
                        <input
                          id={field}
                          name={field}
                          type={"type" in config ? config.type : "text"}
                          autoComplete={
                            field === "firstName"
                              ? "given-name"
                              : field === "lastName"
                                ? "family-name"
                                : field === "email"
                                  ? "email"
                                  : "tel"
                          }
                          placeholder={config.placeholder}
                          value={form[field]}
                          onChange={(e) => handleChange(field, e.target.value)}
                          disabled={status === "loading"}
                          aria-invalid={Boolean(fieldErrors[field])}
                          aria-describedby={fieldErrors[field] ? `${field}-error` : undefined}
                          className={cn(
                            inputClass,
                            fieldErrors[field] && "ring-2 ring-red-accent/40 motion-shake",
                          )}
                        />
                        {fieldErrors[field] ? (
                          <p id={`${field}-error`} className="font-body mt-1.5 text-sm text-red-accent">
                            {fieldErrors[field]}
                          </p>
                        ) : null}
                      </div>
                    );
                  })}
                </div>

                <div className="mt-8 flex justify-center sm:mt-9 lg:mt-10">
                  <SubmitButton
                    variant="primary-md"
                    disabled={status === "loading"}
                    aria-busy={status === "loading"}
                    className="h-11 min-h-0 w-full max-w-[360px] whitespace-nowrap px-4 text-base sm:h-22 sm:max-w-[400px] sm:min-h-0 sm:px-5 sm:text-lg lg:max-w-[440px] lg:px-5 lg:text-xl"
                  >
                    {status === "loading" ? "Sending…" : CONTACT_PAGE.form.submitLabel}
                  </SubmitButton>
                </div>
              </form>
            )}

            {status === "error" ? (
              <p role="alert" className="font-body mt-4 text-center text-sm text-red-accent">
                Something went wrong. Please try again or call us directly.
              </p>
            ) : null}
          </div>
        </div>
      </Container>
    </section>
  );
}
